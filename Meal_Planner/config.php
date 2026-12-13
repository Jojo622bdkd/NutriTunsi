<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

class Env {
    private static array $vars = [];

    public static function load(string $path = __DIR__ . '/.env'): void {
        if (!is_file($path)) return;
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
            [$k, $v] = array_map('trim', explode('=', $line, 2));
            $v = trim($v, "\"' ");
            self::$vars[$k] = $v;
            $_ENV[$k] = $v;
        }
    }

    public static function get(string $key, ?string $default = null): ?string {
        return self::$vars[$key] ?? $_ENV[$key] ?? $default;
    }
}

class Database {
    private static ?PDO $instance = null;

    public static function getInstance(): PDO {
        if (self::$instance !== null) return self::$instance;
        $host = Env::get('DB_HOST', '127.0.0.1');
        $port = Env::get('DB_PORT', '3306');
        $db   = Env::get('DB_NAME', 'meal_planner_db');
        $user = Env::get('DB_USER', 'root');
        $pass = Env::get('DB_PASS', '');
        $dsn  = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
        try {
            self::$instance = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ]);
            return self::$instance;
        } catch (PDOException $e) {
            throw new \RuntimeException("Erreur de connexion à meal_planner_db ({$host}:{$port}).");
        }
    }

    public static function isConnected(): bool {
        if (self::$instance !== null) return true;
        try { self::getInstance(); return true; } catch (\Throwable) { return false; }
    }
}

class Session {
    public static function start(): void {
        if (session_status() === PHP_SESSION_ACTIVE || headers_sent()) return;
        $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'nutritunsi_meal_planner_sessions';
        if (!is_dir($dir)) @mkdir($dir, 0777, true);
        @session_save_path($dir);
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_strict_mode', '1');
        session_set_cookie_params(['lifetime' => 7200, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        session_name('NUTRITUNSI_MEAL_PLANNER_SID');
        session_start();
    }

    public static function regenerate(bool $deleteOld = true): void {
        if (session_status() === PHP_SESSION_ACTIVE) session_regenerate_id($deleteOld);
    }

    public static function get(string $key, mixed $default = null): mixed {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function destroy(): void {
        self::start();
        $_SESSION = [];
        session_destroy();
    }
}

class Csrf {
    public static function getToken(): string {
        Session::start();
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function validateToken(?string $token): bool {
        $stored = Session::get('_csrf_token', '');
        return is_string($token) && $stored !== '' && hash_equals($stored, $token);
    }
}

class Validator {
    public static function sanitizeString(mixed $val): string {
        return trim(strip_tags((string)$val));
    }
}

class Response {
    public static function success(array $data = [], string $message = 'OK', int $code = 200): never {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true, 'message' => $message, 'data' => $data], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function error(string $message = 'Erreur', int $code = 400): never {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }
}


class Locale {
    public static function current(): string {
        $candidate = $_SERVER['HTTP_X_LANGUAGE'] ?? ($_GET['lang'] ?? ($_COOKIE['nutritunsi_lang'] ?? Session::get('language', 'fr')));
        $lang = is_string($candidate) ? strtolower(trim($candidate)) : 'fr';
        if (!in_array($lang, ['fr', 'en', 'ar'], true)) $lang = 'fr';
        Session::set('language', $lang);
        if (!headers_sent() && (($_COOKIE['nutritunsi_lang'] ?? '') !== $lang)) {
            setcookie('nutritunsi_lang', $lang, ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
        }
        return $lang;
    }

    public static function direction(?string $lang = null): string {
        return ($lang ?? self::current()) === 'ar' ? 'rtl' : 'ltr';
    }

    public static function field(array $row, string $base, ?string $lang = null): string {
        $lang = $lang ?? self::current();
        foreach ([$lang, 'fr', 'en', 'ar'] as $candidate) {
            $value = $row[$base . '_' . $candidate] ?? '';
            if (is_string($value) && trim($value) !== '') return $value;
        }
        return '';
    }

    public static function message(string $key, array $values = []): string {
        $lang = self::current();
        $messages = [
            'fr' => [
                'products_page_title' => 'Produits du terroir tunisien',
                'products_seasonal_title' => 'Calendrier saisonnier tunisien',
                'products_producers_title' => 'Nos producteurs du terroir',
                'products_api_added' => 'Produit ajouté avec succès.',
                'products_api_invalid' => 'Veuillez renseigner un nom de produit valide.',
                'products_api_unknown' => 'Action inconnue.',
                'products_csrf' => 'Jeton de sécurité invalide.',
                'planner_page_title' => 'Planificateur de repas',
                'planner_shopping_title' => 'Liste de courses',
                'planner_api_meal_added' => 'Repas ajouté au planning.',
                'planner_api_meal_removed' => 'Repas retiré du planning.',
                'planner_api_item_added' => 'Article ajouté à la liste.',
                'planner_api_item_updated' => 'Liste mise à jour.',
                'planner_api_generated' => '{count} articles générés depuis le planning.',
                'planner_api_invalid' => 'Veuillez vérifier les informations saisies.',
                'planner_api_unknown' => 'Action inconnue.',
                'planner_csrf' => 'Jeton de sécurité invalide.'
            ],
            'en' => [
                'products_page_title' => 'Tunisian local products',
                'products_seasonal_title' => 'Tunisian seasonal calendar',
                'products_producers_title' => 'Our local producers',
                'products_api_added' => 'Product added successfully.',
                'products_api_invalid' => 'Please enter a valid product name.',
                'products_api_unknown' => 'Unknown action.',
                'products_csrf' => 'Invalid security token.',
                'planner_page_title' => 'Meal planner',
                'planner_shopping_title' => 'Shopping list',
                'planner_api_meal_added' => 'Meal added to the plan.',
                'planner_api_meal_removed' => 'Meal removed from the plan.',
                'planner_api_item_added' => 'Item added to the list.',
                'planner_api_item_updated' => 'List updated.',
                'planner_api_generated' => '{count} items generated from the meal plan.',
                'planner_api_invalid' => 'Please check the information you entered.',
                'planner_api_unknown' => 'Unknown action.',
                'planner_csrf' => 'Invalid security token.'
            ],
            'ar' => [
                'products_page_title' => 'المنتجات المحلية التونسية',
                'products_seasonal_title' => 'التقويم الموسمي التونسي',
                'products_producers_title' => 'منتجونا المحليون',
                'products_api_added' => 'تمت إضافة المنتج بنجاح.',
                'products_api_invalid' => 'يرجى إدخال اسم منتج صالح.',
                'products_api_unknown' => 'إجراء غير معروف.',
                'products_csrf' => 'رمز الحماية غير صالح.',
                'planner_page_title' => 'مخطط الوجبات',
                'planner_shopping_title' => 'قائمة التسوق',
                'planner_api_meal_added' => 'تمت إضافة الوجبة إلى الجدول.',
                'planner_api_meal_removed' => 'تمت إزالة الوجبة من الجدول.',
                'planner_api_item_added' => 'تمت إضافة العنصر إلى القائمة.',
                'planner_api_item_updated' => 'تم تحديث القائمة.',
                'planner_api_generated' => 'تم إنشاء {count} عناصر من مخطط الوجبات.',
                'planner_api_invalid' => 'يرجى التحقق من المعلومات المدخلة.',
                'planner_api_unknown' => 'إجراء غير معروف.',
                'planner_csrf' => 'رمز الحماية غير صالح.'
            ]
        ];
        $text = $messages[$lang][$key] ?? $messages['fr'][$key] ?? $key;
        foreach ($values as $name => $value) $text = str_replace('{' . $name . '}', (string)$value, $text);
        return $text;
    }
}

Env::load(__DIR__ . '/.env');
Session::start();
