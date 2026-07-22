<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'PkA Wiki') ?></title>

    <!-- Zekrom Pixel Art Favicon for Browser Tab (Sharp High Res Icon) -->
    <link rel="icon" type="image/png" sizes="32x32 48x48 64x64" href="/HuntAnalyzer/public/assets/images/zekrom.png?v=4">
    <link rel="shortcut icon" type="image/png" sizes="32x32 48x48 64x64" href="/HuntAnalyzer/public/assets/images/zekrom.png?v=4">
    <link rel="apple-touch-icon" sizes="180x180" href="/HuntAnalyzer/public/assets/images/zekrom.png?v=4">

    <link rel="stylesheet" href="/HuntAnalyzer/public/assets/css/main.css">
</head>

<body>
    <div class="saas-layout">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <div class="saas-main-content">
            <?php include __DIR__ . '/topbar.php'; ?>
            <main class="saas-page-body">