<?php

require_once __DIR__ . '/classes/Render.php';

date_default_timezone_set('Europe/Berlin');

$view = ($_GET['view'] ?? 'week') === 'month' ? 'month' : 'week';
$startDate = $view === 'month' ? new DateTime('first day of this month') : null;
$endDate = $view === 'month' ? new DateTime('last day of this month') : null;
$calendar = new Calendar('DE-BY', [], [], $startDate, $endDate);
$renderer = new Render();
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mein Kalender</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <nav class="mb-3" aria-label="Kalenderansicht">
            <a href="?view=week" class="btn btn-<?= $view === 'week' ? 'primary' : 'outline-primary' ?>" aria-current="<?= $view === 'week' ? 'page' : 'false' ?>">Woche</a>
            <a href="?view=month" class="btn btn-<?= $view === 'month' ? 'primary' : 'outline-primary' ?>" aria-current="<?= $view === 'month' ? 'page' : 'false' ?>">Monat</a>
        </nav>
        <?= $renderer->render($calendar) ?>
    </main>
</body>
</html>
