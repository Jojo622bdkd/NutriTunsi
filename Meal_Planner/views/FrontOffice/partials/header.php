<?php
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Session;
use App\Core\Locale;

$currentLang = Locale::current();
$currentDir = Locale::direction($currentLang);
$csrfToken = Csrf::getToken();
$isDbConnected = Database::isConnected();
$resolvedPageTitle = isset($pageTitle) ? Locale::message($pageTitle) : 'NutriTunsi Planificateur';
$fullTitle = htmlspecialchars($resolvedPageTitle . ' | NutriTunsi Planificateur', ENT_QUOTES, 'UTF-8');
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($currentLang, ENT_QUOTES, 'UTF-8'); ?>" dir="<?php echo $currentDir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#174C35">
    <meta name="csrf-token" content="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo $fullTitle; ?></title>
    <script>
        try {
            const saved = localStorage.getItem('nutritunsi_lang');
            if (['fr', 'en', 'ar'].includes(saved)) {
                document.cookie = 'nutritunsi_lang=' + encodeURIComponent(saved) + '; path=/; max-age=31536000; samesite=lax';
                if (document.documentElement.lang !== saved) {
                    document.documentElement.lang = saved;
                    document.documentElement.dir = saved === 'ar' ? 'rtl' : 'ltr';
                    location.replace(location.href);
                }
            }
        } catch (_) {}
    </script>
    <script>
        window.NUTRITUNSI_SERVER = <?php echo json_encode([
            'csrfToken' => $csrfToken,
            'dbConnected' => $isDbConnected,
            'app' => 'Meal_Planner',
            'language' => $currentLang,
            'user' => Session::get('user')
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Manrope:wght@400;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/animations.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/rtl.css">
    <link rel="stylesheet" href="../assets/css/print.css" media="print">
    <script src="../assets/js/config.js"></script>
    <script src="../assets/js/services/ApiClient.js"></script>
    <script src="../assets/translations/fr.js"></script>
    <script src="../assets/translations/en.js"></script>
    <script src="../assets/translations/ar.js"></script>
    <script src="../assets/js/i18n.js"></script>
    <script src="../assets/js/app.js"></script>
    
</head>
<body>
