<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config.php';
require_once dirname(__DIR__, 2) . '/models/ProductModel.php';
require_once dirname(__DIR__, 2) . '/controllers/ProductsController.php';

use App\Controllers\ProductsController;

$controller = new ProductsController();
if (isset($_GET['api'])) {
    $controller->handleApi((string)$_GET['api']);
} else {
    $controller->handlePage((string)($_GET['page'] ?? 'home'));
}
