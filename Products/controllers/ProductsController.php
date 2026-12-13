<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Session;
use App\Core\Response;
use App\Core\Validator;
use App\Models\ProductModel;

class ProductsController {
    private ProductModel $model;

    public function __construct() {
        $this->model = new ProductModel();
    }

    public function handlePage(string $page): void {
        $allowed = ['home', 'seasonal', 'producers'];
        $target = in_array($page, $allowed, true) ? $page : 'home';
        $data = ['producers' => $this->model->listProducers()];
        if ($target === 'home') {
            $region = trim((string)($_GET['region'] ?? ''));
            $data['products'] = $this->model->listProducts($region);
            $data['region'] = $region;
        } elseif ($target === 'seasonal') {
            $data['seasonal'] = $this->model->listSeasonal();
        }
        $pageTitles = ['home' => 'Produits du Terroir', 'seasonal' => 'Calendrier Saisonnier', 'producers' => 'Producteurs Partenaires'];
        $pageTitle = $pageTitles[$target];
        $pageTitleKey = ['home' => 'products_page_title', 'seasonal' => 'seasonal_page_title', 'producers' => 'producers_page_title'][$target];
        $csrfToken = Csrf::getToken();
        $isDbConnected = Database::isConnected();
        $user = Session::get('user');
        extract($data);
        $activePage = $target;
        require dirname(__DIR__) . '/views/FrontOffice/partials/header.php';
        require dirname(__DIR__) . '/views/FrontOffice/partials/navbar.php';
        require dirname(__DIR__) . "/views/FrontOffice/{$target}.php";
        require dirname(__DIR__) . '/views/FrontOffice/partials/footer.php';
    }

    public function handleApi(string $action): void {
        $decoded = json_decode(file_get_contents('php://input'), true);
        $input = is_array($decoded) ? $decoded : $_POST;
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (in_array($action, ['add', 'update', 'archive', 'delete'], true) && $method !== 'POST') Response::error('Méthode non autorisée.', 405);
        if ($method === 'POST') {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['_csrf_token'] ?? '');
            if (!Csrf::validateToken(is_string($token) ? $token : null)) Response::error('Jeton CSRF invalide.', 403);
        }
        try {
            switch ($action) {
                case 'list': Response::success(['products' => $this->model->listProducts((string)($_GET['region'] ?? ''))]);
                case 'seasonal': Response::success(['seasonal' => $this->model->listSeasonal()]);
                case 'add':
                    $id = $this->model->addProduct($this->cleanProductInput($input));
                    Response::success(['id' => $id], 'Produit ajouté.');
                case 'update':
                    $id = (int)($input['id'] ?? 0);
                    if ($id < 1) Response::error('Identifiant invalide.', 422);
                    $this->model->updateProduct($id, $this->cleanProductInput($input));
                    Response::success(['id' => $id], 'Produit modifié.');
                case 'archive':
                    $id = (int)($input['id'] ?? 0);
                    if ($id < 1) Response::error('Identifiant invalide.', 422);
                    $this->model->archiveProduct($id);
                    Response::success(['id' => $id], 'Produit retiré de la boutique. Les données sont conservées.');
                case 'delete':
                    $id = (int)($input['id'] ?? 0);
                    if ($id < 1) Response::error('Identifiant invalide.', 422);
                    $this->model->deleteProduct($id);
                    Response::success(['id' => $id], 'Produit supprimé définitivement de la base de données.');
                default: Response::error('Action inconnue.', 404);
            }
        } catch (\Throwable $e) {
            Response::error('Impossible de traiter la demande.', 400);
        }
    }
    private function cleanProductInput(array $input): array {
        $clean = static fn(string $key, string $fallback = ''): string => Validator::sanitizeString($input[$key] ?? $fallback);
        $price = filter_var($input['price_dt'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($clean('name_fr') === '' || $clean('name_en') === '' || $clean('name_ar') === '' || $price === false || $price < 0) {
            Response::error('Veuillez remplir les noms et saisir un prix valide.', 422);
        }
        return [
            'producer_id' => max(1, (int)($input['producer_id'] ?? 1)),
            'name_fr' => $clean('name_fr'), 'name_en' => $clean('name_en'), 'name_ar' => $clean('name_ar'),
            'title_fr' => $clean('name_fr'), 'title_en' => $clean('name_en'), 'title_ar' => $clean('name_ar'),
            'category' => $clean('category', 'other'), 'price_dt' => (float)$price,
            'unit' => $clean('unit', 'pièce'), 'unit_label' => $clean('unit', 'pièce'),
            'image_url' => $clean('image_url', 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=600&q=80'),
            'terroir_description' => $clean('terroir_description'), 'description_fr' => $clean('terroir_description'),
            'is_bio' => !empty($input['is_bio']), 'in_stock' => !empty($input['in_stock'])
        ];
    }

}
