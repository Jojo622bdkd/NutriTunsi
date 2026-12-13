<?php
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Session;

$csrfToken = Csrf::getToken();
$isDbConnected = Database::isConnected();
$fullTitle = isset($pageTitle) ? htmlspecialchars($pageTitle . ' | NutriTunsi Anti-Gaspi', ENT_QUOTES, 'UTF-8') : 'NutriTunsi Anti-Gaspi';
$activePage = $activePage ?? 'home';
$titleKeys = ['home' => 'ag_nav_baskets', 'reservations' => 'nav_reservations', 'challenges' => 'nav_challenges'];
?>
<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#174C35">
    <meta name="csrf-token" content="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
    <title data-i18n-title="<?php echo $titleKeys[$activePage] ?? ''; ?>"><?php echo $fullTitle; ?></title>
    <script>
        try {
            const lang = localStorage.getItem('nutritunsi_lang');
            if (['fr', 'en', 'ar'].includes(lang)) {
                document.documentElement.lang = lang;
                document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
            }
        } catch (_) {}
    </script>
    <script>
        window.NUTRITUNSI_SERVER = <?php echo json_encode([
            'csrfToken' => $csrfToken,
            'dbConnected' => $isDbConnected,
            'app' => 'Anti_Gaspillage',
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
