
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle ?? 'ApartRent') ?></title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css?v=103">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/auth.css?v=101">
</head>

<body>

    <main>
        <?= $content ?? '' ?>
    </main>

</body>
</html>
