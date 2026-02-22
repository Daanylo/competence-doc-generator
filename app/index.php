<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/helpers.php';

$db = getDb();
extract(loadDocumentData($db));

$isEmbed = isset($_GET['embed']) && $_GET['embed'] == '1';
$activePage = 'view';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competence Document – <?= htmlspecialchars($studentName ?: 'Your Name') ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Climate+Crisis:YEAR@1979&display=swap" rel="stylesheet">
    <?php if ($isEmbed): ?>
    <style>
        .top-bar { display: none !important; }
        .document { padding-top: 16px; }
    </style>
    <?php endif; ?>
</head>
<body>
    <?php if (!$isEmbed): ?>
        <?php include __DIR__ . '/includes/navbar.php'; ?>
    <?php endif; ?>

    <main class="document">
        <?php include __DIR__ . '/includes/view_cover.php'; ?>
        <?php include __DIR__ . '/includes/view_persona.php'; ?>
        <?php include __DIR__ . '/includes/view_context.php'; ?>
        <?php include __DIR__ . '/includes/view_competence.php'; ?>
        <?php include __DIR__ . '/includes/view_kpi.php'; ?>
        <?php include __DIR__ . '/includes/view_sprints.php'; ?>
        <?php include __DIR__ . '/includes/view_evaluation.php'; ?>
        <?php include __DIR__ . '/includes/view_feedpulse.php'; ?>
    </main>

    <script src="app.js"></script>
</body>
</html>
