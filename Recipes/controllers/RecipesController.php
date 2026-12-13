<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Core\Validator;
use App\Models\RecipeModel;

class RecipesController {
    private RecipeModel $model;

    public function __construct() {
        $this->model = new RecipeModel();
    }

    public function handlePage(string $page): void {
        $allowed = ['home', 'detail', 'favorites', 'manage'];
        $target = in_array($page, $allowed, true) ? $page : 'home';
        $data = ['categories' => $this->model->listCategories()];

        if ($target === 'home') {
            $q = trim((string)($_GET['q'] ?? ''));
            $cat = (int)($_GET['cat'] ?? 0);
            $data['recipes'] = $this->model->listRecipes($q, $cat);
            $data['q'] = $q;
            $data['cat'] = $cat;
        } elseif ($target === 'detail') {
            $id = (int)($_GET['id'] ?? 1);
            $data['recipe'] = $this->model->getDetail($id);
        } elseif ($target === 'favorites') {
            $data['recipes'] = $this->model->listFavorites();
        }

        extract($data);
        $activePage = $target;
        $lang = \App\Core\Locale::current();
        $pageTitles = [
            'home' => ['fr' => 'Recettes du terroir tunisien', 'en' => 'Tunisian local recipes', 'ar' => 'وصفات من المطبخ التونسي'],
            'detail' => ['fr' => 'Détail de la recette', 'en' => 'Recipe details', 'ar' => 'تفاصيل الوصفة'],
            'favorites' => ['fr' => 'Mes recettes favorites', 'en' => 'My favorite recipes', 'ar' => 'وصفاتي المفضلة'],
            'manage' => ['fr' => 'Ajouter une recette', 'en' => 'Add a recipe', 'ar' => 'إضافة وصفة']
        ];
        $pageTitle = $pageTitles[$target][$lang];
        $isBackOffice = ($target === 'manage');
        require dirname(__DIR__) . '/views/FrontOffice/partials/header.php';
        require dirname(__DIR__) . '/views/FrontOffice/partials/navbar.php';
        $viewArea = $target === 'manage' ? 'BackOffice' : 'FrontOffice';
        require dirname(__DIR__) . "/views/{$viewArea}/{$target}.php";
        require dirname(__DIR__) . '/views/FrontOffice/partials/footer.php';
    }

    public function handleApi(string $action): void {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['_csrf_token'] ?? '');
            if (!Csrf::validateToken($token)) Response::error('Jeton CSRF invalide.', 403);
        }
        try {
            switch ($action) {
                case 'list':
                    Response::success(['recipes' => $this->model->listRecipes((string)($_GET['q'] ?? ''), (int)($_GET['cat'] ?? 0))]);
                case 'favorite':
                    $recipeId = (int)($input['recipe_id'] ?? 0);
                    if ($recipeId < 1) Response::error('Identifiant de recette invalide.', 422);
                    $added = $this->model->toggleFavorite($recipeId);
                    Response::success(['favorited' => $added], $added ? 'Ajouté aux favoris.' : 'Retiré des favoris.');
                case 'review':
                    $recipeId = (int)($input['recipe_id'] ?? 0);
                    $rating = (int)($input['rating'] ?? 5);
                    $comment = Validator::sanitizeString($input['comment'] ?? '');
                    if ($recipeId < 1) Response::error('Identifiant de recette invalide.', 422);
                    if ($comment === '' || $rating < 1 || $rating > 5) Response::error('Veuillez saisir un commentaire et une note valide.', 422);
                    $this->model->addReview(
                        $recipeId,
                        Validator::sanitizeString($input['reviewer_name'] ?? 'Membre NutriTunsi'),
                        $rating,
                        $comment
                    );
                    Response::success([], 'Avis enregistré.');
                case 'create':
                    $localizedTitle = array_map('trim', [
                        (string)($input['title_fr'] ?? ''), (string)($input['title_en'] ?? ''), (string)($input['title_ar'] ?? '')
                    ]);
                    $localizedDescription = array_map('trim', [
                        (string)($input['description_fr'] ?? ''), (string)($input['description_en'] ?? ''), (string)($input['description_ar'] ?? '')
                    ]);
                    $localizedInstructions = array_map('trim', [
                        (string)($input['instructions_fr'] ?? ''), (string)($input['instructions_en'] ?? ''), (string)($input['instructions_ar'] ?? '')
                    ]);
                    if (!array_filter($localizedTitle) || !array_filter($localizedDescription) || !array_filter($localizedInstructions)) {
                        Response::error('Veuillez vérifier les champs obligatoires.', 422);
                    }
                    $id = $this->model->createRecipe([
                        'category_id' => max(1, (int)($input['category_id'] ?? 1)),
                        'author_name' => Validator::sanitizeString($input['author_name'] ?? 'Chef NutriTunsi'),
                        'title_fr' => Validator::sanitizeString($input['title_fr'] ?? ''),
                        'title_en' => Validator::sanitizeString($input['title_en'] ?? ''),
                        'title_ar' => Validator::sanitizeString($input['title_ar'] ?? ''),
                        'description_fr' => Validator::sanitizeString($input['description_fr'] ?? ''),
                        'description_en' => Validator::sanitizeString($input['description_en'] ?? ''),
                        'description_ar' => Validator::sanitizeString($input['description_ar'] ?? ''),
                        'instructions_fr' => Validator::sanitizeString($input['instructions_fr'] ?? ''),
                        'instructions_en' => Validator::sanitizeString($input['instructions_en'] ?? ''),
                        'instructions_ar' => Validator::sanitizeString($input['instructions_ar'] ?? ''),
                        'difficulty' => Validator::sanitizeString($input['difficulty'] ?? 'easy'),
                        'prep_time_min' => max(0, (int)($input['prep_time_min'] ?? 15)),
                        'cook_time_min' => max(0, (int)($input['cook_time_min'] ?? 20)),
                        'default_servings' => max(1, (int)($input['default_servings'] ?? 2)),
                        'instructions' => Validator::sanitizeString($input['instructions'] ?? '')
                    ]);
                    Response::success(['id' => $id], 'Recette créée.');
                default:
                    Response::error('Action inconnue.', 404);
            }
        } catch (\Throwable $e) {
            error_log('[Recipes API] ' . $e->getMessage());
            Response::error('Impossible de traiter la demande.', 400);
        }
    }
}
