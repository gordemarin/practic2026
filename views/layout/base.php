<?php

// Ожидается, что переменные:
// - $pageTitle
// - $view (имя шаблона без расширения, например 'home')
// - остальные параметры приходят через extract() в index.php

$view = $view ?? 'home';

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle ?? 'QPICK') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body class="page">
<div class="page__inner">
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="page__content">
        <?php include __DIR__ . '/../' . $view . '.php'; ?>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</div>
</body>
</html>

