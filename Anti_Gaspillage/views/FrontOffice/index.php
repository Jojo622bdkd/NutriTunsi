<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config.php';
require_once dirname(__DIR__, 2) . '/models/WasteModel.php';
require_once dirname(__DIR__, 2) . '/controllers/WasteController.php';

use App\Controllers\WasteController;

$controller = new WasteController();
if (isset($_GET['api'])) {
    $controller->handleApi((string)$_GET['api']);
} else {
    $controller->handlePage((string)($_GET['page'] ?? 'home'));
}
