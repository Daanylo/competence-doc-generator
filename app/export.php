<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/helpers.php';

$db = getDb();
extract(loadDocumentData($db));

$activePage = 'export';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export PDF – Competence Document</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .export-controls {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #1a1a2e;
            padding: 16px 32px;
            display: flex;
            justify-content: center;
            gap: 16px;
            z-index: 100;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.3);
        }

        @media print {
            .top-bar, .export-controls { display: none !important; }
            body { margin: 0; padding: 0; font-family: 'Montserrat', sans-serif !important; }
            .document { padding: 0 !important; max-width: none !important; }
            .page {
                break-after: page;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                padding: 18mm 22mm !important;
                min-height: 0 !important;
                width: 100% !important;
                position: static !important;
            }
            .page:last-child { break-after: auto; }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>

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

    <div class="export-controls">
        <button onclick="window.print()" class="btn btn-primary">Save as PDF (Ctrl+P)</button>
        <a href="index.php" class="btn btn-secondary">Back to View</a>
    </div>
</body>
</html>
