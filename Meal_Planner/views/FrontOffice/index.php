<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config.php';
require_once dirname(__DIR__, 2) . '/models/MealPlanModel.php';
require_once dirname(__DIR__, 2) . '/controllers/MealPlannerController.php';

use App\Controllers\MealPlannerController;

$controller = new MealPlannerController();
if (isset($_GET['api'])) {
    $controller->handleApi((string)$_GET['api']);
} else {
    $controller->handlePage((string)($_GET['page'] ?? 'home'));
}
