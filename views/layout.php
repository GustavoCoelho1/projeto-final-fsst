<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?> | Central de chamados</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header><a href="/">Central de chamados</a></header>
    <main<?= $view === 'home' ? ' class="dashboard"' : '' ?>>
        <h1><?= escape($title) ?></h1>
        <?php require __DIR__ . '/' . $view . '.php'; ?>
    </main>
</body>
</html>
