<?php
require_once __DIR__ . '/db.php';

$db = getDb();
$docId = getOrCreateDocument($db);
$meta = getMeta($db, $docId);
$sections = getSections($db, $docId);
$profiles = getCompetenceProfiles($db, $docId);
$kpis = getKpis($db, $docId);
$sprints = getSprints($db, $docId);
$versions = getVersions($db, $docId);

$studentName = isset($meta['student_name']) ? $meta['student_name'] : 'Your Name';
$documentDate = isset($meta['document_date']) ? $meta['document_date'] : date('d-m-Y');

function nl2p_export($text) {
    if (trim($text) === '') return '';
    $paragraphs = preg_split('/\n{2,}/', trim($text));
    $html = '';
    foreach ($paragraphs as $p) {
        $html .= '<p>' . nl2br(htmlspecialchars(trim($p))) . '</p>';
    }
    return $html;
}

function levelClass_export($level) {
    switch ((int)$level) {
        case 1: return 'level-1';
        case 2: return 'level-2';
        case 3: return 'level-3';
        default: return 'level-0';
    }
}

function levelLabel_export($level) {
    return $level > 0 ? (string)$level : '';
}

$regularKpis = [];
$profKpis = [];
foreach ($kpis as $k) {
    if ($k['is_professional_dev']) {
        $profKpis[] = $k;
    } else {
        $regularKpis[] = $k;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export PDF – Competence Document</title>
    <link rel="stylesheet" href="style.css">
    <style>
        @media print {
            .top-bar, .export-controls, .no-print { display: none !important; }
            body { background: white; margin: 0; padding: 0; }
            .document { padding: 0; max-width: none; }
            .page {
                page-break-after: always;
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 20mm 25mm;
                min-height: 257mm;
            }
            .page:last-child { page-break-after: auto; }
        }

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
    </style>
</head>
<body>
    <nav class="top-bar">
        <div class="nav-left">
            <h1 class="nav-title">Competence Document</h1>
        </div>
        <div class="nav-right">
            <a href="index.php" class="btn btn-nav">View</a>
            <a href="edit.php" class="btn btn-nav">Edit</a>
            <a href="versions.php" class="btn btn-nav">Versions (<?= count($versions) ?>)</a>
            <a href="export.php" class="btn btn-nav active">Export PDF</a>
        </div>
    </nav>

    <main class="document">
        <div class="page" id="page-cover">
            <div class="cover-page">
                <h1>Competence Document</h1>
                <p class="cover-name"><?= htmlspecialchars($studentName) ?></p>
                <p class="cover-date"><?= htmlspecialchars($documentDate) ?></p>
            </div>
        </div>

        <div class="page">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>1. Persona</h2>
            <?php if (!empty($meta['student_photo'])): ?>
                <img src="<?= htmlspecialchars($meta['student_photo']) ?>" alt="Photo" class="persona-photo">
            <?php endif; ?>
            <?= nl2p_export(isset($sections['persona']['content']) ? $sections['persona']['content'] : '') ?>
        </div>

        <div class="page">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>2. Context & Learning Plan</h2>
            <?= nl2p_export(isset($sections['context_learning_plan']['content']) ? $sections['context_learning_plan']['content'] : '') ?>
        </div>

        <div class="page">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>3. Competence Profile</h2>
            <?php foreach ($profiles as $versionLabel => $rows): ?>
                <h3><?= htmlspecialchars($versionLabel) ?></h3>
                <table class="competence-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Analysing</th>
                            <th>Advising</th>
                            <th>Designing</th>
                            <th>Realising</th>
                            <th>Managing</th>
                            <th>Prof. Standard</th>
                            <th>Personal Leadership</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                        <tr>
                            <td class="row-label"><?= htmlspecialchars($row['row_name']) ?></td>
                            <td class="<?= levelClass_export($row['analysing']) ?>"><?= levelLabel_export($row['analysing']) ?></td>
                            <td class="<?= levelClass_export($row['advising']) ?>"><?= levelLabel_export($row['advising']) ?></td>
                            <td class="<?= levelClass_export($row['designing']) ?>"><?= levelLabel_export($row['designing']) ?></td>
                            <td class="<?= levelClass_export($row['realising']) ?>"><?= levelLabel_export($row['realising']) ?></td>
                            <td class="<?= levelClass_export($row['managing']) ?>"><?= levelLabel_export($row['managing']) ?></td>
                            <td class="<?= levelClass_export($row['professional_standard']) ?>"><?= levelLabel_export($row['professional_standard']) ?></td>
                            <td class="<?= levelClass_export($row['personal_leadership']) ?>"><?= levelLabel_export($row['personal_leadership']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endforeach; ?>
            <div class="level-legend">
                <span class="legend-item"><span class="legend-box level-1"></span> Level 1</span>
                <span class="legend-item"><span class="legend-box level-2"></span> Level 2</span>
                <span class="legend-item"><span class="legend-box level-3"></span> Level 3</span>
            </div>
        </div>

        <div class="page">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>4. KPI-table with Proof</h2>
            <?php if (!empty($kpis)): ?>
            <table class="kpi-table">
                <thead><tr><th>KPI</th><th>Proof</th><th>Rating</th></tr></thead>
                <tbody>
                    <?php foreach ($regularKpis as $kpi): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($kpi['kpi_code']) ?></strong><br><?= nl2br(htmlspecialchars($kpi['kpi_description'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($kpi['proof_text'])) ?>
                            <?php foreach (explode("\n", $kpi['proof_links']) as $link): ?>
                                <?php if (trim($link)): ?><br><a href="<?= htmlspecialchars(trim($link)) ?>"><?= htmlspecialchars(trim($link)) ?></a><?php endif; ?>
                            <?php endforeach; ?>
                        </td>
                        <td class="rating-cell"><?= htmlspecialchars($kpi['rating']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (!empty($profKpis)): ?>
                    <tr class="kpi-section-header"><td colspan="3"><strong>Professional Development</strong></td></tr>
                    <?php foreach ($profKpis as $kpi): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($kpi['kpi_code']) ?></strong><br><?= nl2br(htmlspecialchars($kpi['kpi_description'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($kpi['proof_text'])) ?>
                            <?php foreach (explode("\n", $kpi['proof_links']) as $link): ?>
                                <?php if (trim($link)): ?><br><a href="<?= htmlspecialchars(trim($link)) ?>"><?= htmlspecialchars(trim($link)) ?></a><?php endif; ?>
                            <?php endforeach; ?>
                        </td>
                        <td class="rating-cell"><?= htmlspecialchars($kpi['rating']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <div class="page">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>5. Sprint Retrospectives</h2>
            <?php foreach ($sprints as $sprint): ?>
                <h3>Sprint <?= $sprint['sprint_number'] ?></h3>
                <?= nl2p_export($sprint['content']) ?>
            <?php endforeach; ?>
        </div>

        <div class="page">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>6. Evaluation and Reflection</h2>
            <?= nl2p_export(isset($sections['evaluation_reflection']['content']) ? $sections['evaluation_reflection']['content'] : '') ?>
        </div>

        <div class="page">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>7. Feedpulse</h2>
            <?= nl2p_export(isset($sections['feedpulse']['content']) ? $sections['feedpulse']['content'] : '') ?>
        </div>
    </main>

    <div class="export-controls no-print">
        <button onclick="window.print()" class="btn btn-primary">Print / Save as PDF (Ctrl+P)</button>
        <a href="index.php" class="btn btn-secondary">Back to View</a>
    </div>
</body>
</html>
