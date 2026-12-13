<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Locale;
use App\Core\Response;
use App\Core\Validator;
use App\Models\MealPlanModel;

class MealPlannerController {
    private MealPlanModel $model;

    public function __construct() {
        $this->model = new MealPlanModel();
    }

    public function handlePage(string $page): void {
        Locale::current();
        $target = $page === 'shopping' ? 'shopping' : 'home';
        $data = $target === 'shopping'
            ? $this->model->getShoppingList()
            : $this->model->getActivePlan();
        extract($data);
        $activePage = $target;
        $pageTitle = $target === 'shopping' ? 'planner_shopping_title' : 'planner_page_title';
        require dirname(__DIR__) . '/views/FrontOffice/partials/header.php';
        require dirname(__DIR__) . '/views/FrontOffice/partials/navbar.php';
        require dirname(__DIR__) . "/views/FrontOffice/{$target}.php";
        require dirname(__DIR__) . '/views/FrontOffice/partials/footer.php';
    }

    public function handleApi(string $action): void {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['_csrf_token'] ?? '');
            if (!Csrf::validateToken($token)) Response::error(Locale::message('planner_csrf'), 403);
        }
        try {
            switch ($action) {
                case 'add-meal':
                    $planId = (int)($input['meal_plan_id'] ?? 0);
                    if ($planId < 1) {
                        $activePlan = $this->model->getOrCreateActivePlan();
                        $planId = (int)($activePlan['plan']['id'] ?? 0);
                    }
                    $day = Validator::sanitizeString($input['day_of_week'] ?? '');
                    $slot = Validator::sanitizeString($input['meal_slot'] ?? '');
                    $title = Validator::sanitizeString($input['custom_meal_title'] ?? '');
                    $calories = max(0, (int)($input['calories'] ?? 0));
                    if ($planId < 1 || $title === '') Response::error(Locale::message('planner_api_invalid'), 422);
                    try {
                        $id = $this->model->addMealItem($planId, $day, $slot, $title, $calories, Validator::sanitizeString($input['notes'] ?? ''));
                    } catch (\InvalidArgumentException $e) {
                        Response::error(Locale::message('planner_api_invalid'), 422);
                    }
                    Response::success(['id' => $id], Locale::message('planner_api_meal_added'));
                case 'delete-meal':
                    $id = (int)($input['id'] ?? 0);
                    if ($id < 1) Response::error(Locale::message('planner_api_invalid'), 422);
                    $this->model->deleteMealItem($id);
                    Response::success([], Locale::message('planner_api_meal_removed'));
                case 'add-shopping':
                    $name = Validator::sanitizeString($input['item_name'] ?? '');
                    $quantity = (float)($input['quantity'] ?? 1);
                    if ($name === '' || $quantity <= 0) Response::error(Locale::message('planner_api_invalid'), 422);
                    $id = $this->model->addShoppingItem(2, $name, $quantity, Validator::sanitizeString($input['unit'] ?? 'unit'));
                    Response::success(['id' => $id], Locale::message('planner_api_item_added'));
                case 'toggle-shopping':
                    $id = (int)($input['id'] ?? 0);
                    if ($id < 1) Response::error(Locale::message('planner_api_invalid'), 422);
                    $this->model->toggleShoppingItem($id);
                    Response::success([], Locale::message('planner_api_item_updated'));
                case 'generate-shopping':
                    $n = $this->model->generateFromPlan(2);
                    Response::success(['count' => $n], Locale::message('planner_api_generated', ['count' => $n]));
                default:
                    Response::error(Locale::message('planner_api_unknown'), 404);
            }
        } catch (\Throwable $e) {
            error_log('[Meal_Planner API] ' . $e->getMessage());
            Response::error(Locale::message('planner_api_invalid'), 400);
        }
    }
}
