<?php
declare(strict_types=1);

$moduleRoot = dirname(__DIR__, 2);
require_once $moduleRoot . '/config.php';
require_once $moduleRoot . '/models/UserModel.php';
require_once $moduleRoot . '/controllers/UsersController.php';

use App\Controllers\UsersController;

$controller = new UsersController();
if (isset($_GET['api'])) {
    $controller->handleApi((string) $_GET['api']);
} else {
    $controller->handlePage((string) ($_GET['page'] ?? 'home'));
}
