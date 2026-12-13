<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Core\Validator;
use App\Models\WasteModel;

class WasteController {
    private WasteModel $model;

    public function __construct() {
        $this->model = new WasteModel();
    }

    public function handlePage(string $page): void {
        $allowed = ['home', 'reservations', 'challenges'];
        $target = in_array($page, $allowed, true) ? $page : 'home';
        $data = [];
        if ($target === 'home') {
            $city = trim((string)($_GET['city'] ?? ''));
            $data['offers'] = $this->model->listOffers($city);
            $data['city'] = $city;
        } elseif ($target === 'reservations') {
            $data['reservations'] = $this->model->listReservations();
        } else {
            $data['challenges'] = $this->model->listChallenges();
        }
        extract($data);
        $activePage = $target;
        require dirname(__DIR__) . '/views/FrontOffice/partials/header.php';
        require dirname(__DIR__) . '/views/FrontOffice/partials/navbar.php';
        require dirname(__DIR__) . "/views/FrontOffice/{$target}.php";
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
                case 'offers':
                    Response::success(['offers' => $this->model->listOffers((string)($_GET['city'] ?? ''))]);
                case 'reserve':
                    $offerId = (int)($input['offer_id'] ?? 0);
                    if ($offerId < 1) Response::error('Offre invalide.', 422);
                    $email = Validator::sanitizeString($input['customer_email'] ?? '');
                    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        Response::error('Adresse email invalide.', 422);
                    }
                    $code = $this->model->reserveOffer(
                        $offerId,
                        Validator::sanitizeString($input['customer_name'] ?? 'Client NutriTunsi'),
                        $email,
                        max(1, (int)($input['quantity'] ?? 1))
                    );
                    Response::success(['reservation_code' => $code], "Panier réservé ! Code : {$code}");
                case 'challenges':
                    Response::success(['challenges' => $this->model->listChallenges()]);
                default:
                    Response::error('Action inconnue.', 404);
            }
        } catch (\Throwable $e) {
            Response::error($e->getMessage(), 400);
        }
    }
}
