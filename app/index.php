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

function nl2p($text) {
    if (trim($text) === '') return '<p class="placeholder">Click edit to add content...</p>';
    $paragraphs = preg_split('/\n{2,}/', trim($text));
    $html = '';
    foreach ($paragraphs as $p) {
        $html .= '<p>' . nl2br(htmlspecialchars(trim($p))) . '</p>';
    }
    return $html;
}

function levelClass($level) {
    switch ((int)$level) {
        case 1: return 'level-1';
        case 2: return 'level-2';
        case 3: return 'level-3';
        default: return 'level-0';
    }
}

function levelLabel($level) {
    return $level > 0 ? (string)$level : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competence Document – <?= htmlspecialchars($studentName ?: 'Your Name') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="top-bar">
        <div class="nav-left">
            <h1 class="nav-title">Competence Document</h1>
        </div>
        <div class="nav-right">
            <a href="index.php" class="btn btn-nav active">View</a>
            <a href="edit.php" class="btn btn-nav">Edit</a>
            <a href="versions.php" class="btn btn-nav">Versions (<?= count($versions) ?>)</a>
            <a href="export.php" class="btn btn-nav">Export PDF</a>
        </div>
    </nav>

    <main class="document">
        <div class="page" id="page-cover">
            <div class="cover-page">
                <h1>Competence Document</h1>
                <p class="cover-name"><?= htmlspecialchars($studentName ?: 'Your Name') ?></p>
                <p class="cover-date"><?= htmlspecialchars($documentDate) ?></p>
            </div>
        </div>

        <div class="page" id="page-persona">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>1. Persona</h2>
            <?php if (!empty($meta['student_photo'])): ?>
                <img src="<?= htmlspecialchars($meta['student_photo']) ?>" alt="Student photo" class="persona-photo">
            <?php endif; ?>
            <div class="section-content">
                <?= nl2p(isset($sections['persona']['content']) ? $sections['persona']['content'] : '') ?>
            </div>
        </div>

        <div class="page" id="page-context">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>2. Context & Learning Plan</h2>
            <div class="section-content">
                <?= nl2p(isset($sections['context_learning_plan']['content']) ? $sections['context_learning_plan']['content'] : '') ?>
            </div>
        </div>

        <div class="page" id="page-competence">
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
                            <td class="<?= levelClass($row['analysing']) ?>"><?= levelLabel($row['analysing']) ?></td>
                            <td class="<?= levelClass($row['advising']) ?>"><?= levelLabel($row['advising']) ?></td>
                            <td class="<?= levelClass($row['designing']) ?>"><?= levelLabel($row['designing']) ?></td>
                            <td class="<?= levelClass($row['realising']) ?>"><?= levelLabel($row['realising']) ?></td>
                            <td class="<?= levelClass($row['managing']) ?>"><?= levelLabel($row['managing']) ?></td>
                            <td class="<?= levelClass($row['professional_standard']) ?>"><?= levelLabel($row['professional_standard']) ?></td>
                            <td class="<?= levelClass($row['personal_leadership']) ?>"><?= levelLabel($row['personal_leadership']) ?></td>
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

        <div class="page" id="page-kpi">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>4. KPI-table with Proof</h2>

            <?php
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

            <?php if (empty($kpis)): ?>
                <p class="placeholder">No KPIs added yet. Click edit to add KPIs.</p>
            <?php else: ?>
                <table class="kpi-table">
                    <thead>
                        <tr>
                            <th>KPI</th>
                            <th>Proof</th>
                            <th>Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($regularKpis as $kpi): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($kpi['kpi_code']) ?></strong><br>
                                <?= nl2br(htmlspecialchars($kpi['kpi_description'])) ?>
                            </td>
                            <td>
                                <?= nl2br(htmlspecialchars($kpi['proof_text'])) ?>
                                <?php if ($kpi['proof_links']): ?>
                                    <?php foreach (explode("\n", $kpi['proof_links']) as $link): ?>
                                        <?php if (trim($link)): ?>
                                            <br><a href="<?= htmlspecialchars(trim($link)) ?>" target="_blank"><?= htmlspecialchars(trim($link)) ?></a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                            <td class="rating-cell"><?= htmlspecialchars($kpi['rating']) ?></td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if (!empty($profKpis)): ?>
                        <tr class="kpi-section-header">
                            <td colspan="3"><strong>Professional Development</strong></td>
                        </tr>
                        <?php foreach ($profKpis as $kpi): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($kpi['kpi_code']) ?></strong><br>
                                <?= nl2br(htmlspecialchars($kpi['kpi_description'])) ?>
                            </td>
                            <td>
                                <?= nl2br(htmlspecialchars($kpi['proof_text'])) ?>
                                <?php if ($kpi['proof_links']): ?>
                                    <?php foreach (explode("\n", $kpi['proof_links']) as $link): ?>
                                        <?php if (trim($link)): ?>
                                            <br><a href="<?= htmlspecialchars(trim($link)) ?>" target="_blank"><?= htmlspecialchars(trim($link)) ?></a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                            <td class="rating-cell"><?= htmlspecialchars($kpi['rating']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="page" id="page-sprints">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>5. Sprint Retrospectives</h2>
            <?php foreach ($sprints as $sprint): ?>
                <h3>Sprint <?= $sprint['sprint_number'] ?></h3>
                <div class="section-content">
                    <?= nl2p($sprint['content']) ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="page" id="page-evaluation">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>6. Evaluation and Reflection</h2>
            <div class="section-content">
                <?= nl2p(isset($sections['evaluation_reflection']['content']) ? $sections['evaluation_reflection']['content'] : '') ?>
            </div>
        </div>

        <div class="page" id="page-feedpulse">
            <div class="page-header">
                <span>Competence Document <?= htmlspecialchars($studentName) ?></span>
                <span><?= htmlspecialchars($documentDate) ?></span>
            </div>
            <h2>7. Feedpulse</h2>
            <div class="section-content">
                <?= nl2p(isset($sections['feedpulse']['content']) ? $sections['feedpulse']['content'] : '') ?>
            </div>
        </div>
    </main>

    <script src="app.js"></script>
</body>
</html>
