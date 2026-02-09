<?php
require_once __DIR__ . '/db.php';

$db = getDb();
$docId = getOrCreateDocument($db);
$versions = getVersions($db, $docId);
$meta = getMeta($db, $docId);
$studentName = isset($meta['student_name']) ? $meta['student_name'] : 'Your Name';

$viewVersion = null;
if (isset($_GET['view'])) {
    $versionId = (int)$_GET['view'];
    $stmt = $db->prepare('SELECT * FROM versions WHERE id = ? AND document_id = ?');
    $stmt->execute([$versionId, $docId]);
    $viewVersion = $stmt->fetch();
}

if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $stmt = $db->prepare('DELETE FROM versions WHERE id = ? AND document_id = ?');
    $stmt->execute([$delId, $docId]);
    header('Location: versions.php');
    exit;
}

if (isset($_GET['restore'])) {
    $restoreId = (int)$_GET['restore'];
    $stmt = $db->prepare('SELECT snapshot FROM versions WHERE id = ? AND document_id = ?');
    $stmt->execute([$restoreId, $docId]);
    $row = $stmt->fetch();

    if ($row) {
        $snapshot = json_decode($row['snapshot'], true);

        if (!empty($snapshot['meta'])) {
            foreach ($snapshot['meta'] as $key => $val) {
                $stmt = $db->prepare('UPDATE document_meta SET meta_value = ? WHERE document_id = ? AND meta_key = ?');
                $stmt->execute([$val, $docId, $key]);
            }
        }

        if (!empty($snapshot['sections'])) {
            foreach ($snapshot['sections'] as $key => $sec) {
                $content = isset($sec['content']) ? $sec['content'] : '';
                $stmt = $db->prepare('UPDATE document_sections SET content = ? WHERE document_id = ? AND section_key = ?');
                $stmt->execute([$content, $docId, $key]);
            }
        }

        if (!empty($snapshot['sprints'])) {
            foreach ($snapshot['sprints'] as $sprint) {
                $content = isset($sprint['content']) ? $sprint['content'] : '';
                $stmt = $db->prepare('UPDATE sprint_retrospectives SET content = ? WHERE document_id = ? AND sprint_number = ?');
                $stmt->execute([$content, $docId, $sprint['sprint_number']]);
            }
        }

        header('Location: versions.php?restored=1');
        exit;
    }
}

function nl2p_version($text) {
    if (trim($text) === '') return '<em>Empty</em>';
    $paragraphs = preg_split('/\n{2,}/', trim($text));
    $html = '';
    foreach ($paragraphs as $p) {
        $html .= '<p>' . nl2br(htmlspecialchars(trim($p))) . '</p>';
    }
    return $html;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Versions – Competence Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="top-bar">
        <div class="nav-left">
            <h1 class="nav-title">Competence Document</h1>
        </div>
        <div class="nav-right">
            <a href="index.php" class="btn btn-nav">View</a>
            <a href="edit.php" class="btn btn-nav">Edit</a>
            <a href="versions.php" class="btn btn-nav active">Versions (<?= count($versions) ?>)</a>
            <a href="export.php" class="btn btn-nav">Export PDF</a>
        </div>
    </nav>

    <main class="versions-container">
        <?php if (isset($_GET['restored'])): ?>
            <div class="alert alert-success">Version restored successfully!</div>
        <?php endif; ?>

        <?php if ($viewVersion): ?>
            <div class="version-viewer">
                <div class="version-viewer-header">
                    <h2>Version <?= $viewVersion['version_number'] ?></h2>
                    <span class="version-date"><?= htmlspecialchars($viewVersion['created_at']) ?></span>
                    <?php if ($viewVersion['notes']): ?>
                        <span class="version-notes"><?= htmlspecialchars($viewVersion['notes']) ?></span>
                    <?php endif; ?>
                    <div class="version-viewer-actions">
                        <a href="versions.php?restore=<?= $viewVersion['id'] ?>" class="btn btn-success" onclick="return confirm('Restore this version? Current data will be overwritten.')">Restore This Version</a>
                        <a href="versions.php" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>

                <?php $snap = json_decode($viewVersion['snapshot'], true); ?>
                <div class="version-content">
                    <h3>Persona</h3>
                    <?= nl2p_version(isset($snap['sections']['persona']['content']) ? $snap['sections']['persona']['content'] : '') ?>

                    <h3>Context & Learning Plan</h3>
                    <?= nl2p_version(isset($snap['sections']['context_learning_plan']['content']) ? $snap['sections']['context_learning_plan']['content'] : '') ?>

                    <?php if (!empty($snap['profiles'])): ?>
                        <h3>Competence Profile</h3>
                        <?php foreach ($snap['profiles'] as $label => $rows): ?>
                            <h4><?= htmlspecialchars($label) ?></h4>
                            <table class="competence-table">
                                <thead>
                                    <tr>
                                        <th></th><th>Ana</th><th>Adv</th><th>Des</th><th>Rea</th><th>Man</th><th>PS</th><th>PL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows as $r): ?>
                                    <tr>
                                        <td class="row-label"><?= htmlspecialchars($r['row_name']) ?></td>
                                        <td><?= $r['analysing'] ? $r['analysing'] : '-' ?></td>
                                        <td><?= $r['advising'] ? $r['advising'] : '-' ?></td>
                                        <td><?= $r['designing'] ? $r['designing'] : '-' ?></td>
                                        <td><?= $r['realising'] ? $r['realising'] : '-' ?></td>
                                        <td><?= $r['managing'] ? $r['managing'] : '-' ?></td>
                                        <td><?= $r['professional_standard'] ? $r['professional_standard'] : '-' ?></td>
                                        <td><?= $r['personal_leadership'] ? $r['personal_leadership'] : '-' ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if (!empty($snap['kpis'])): ?>
                        <h3>KPIs</h3>
                        <table class="kpi-table">
                            <thead><tr><th>KPI</th><th>Proof</th><th>Rating</th></tr></thead>
                            <tbody>
                                <?php foreach ($snap['kpis'] as $kpi): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($kpi['kpi_code']) ?></strong><br><?= nl2br(htmlspecialchars($kpi['kpi_description'])) ?></td>
                                    <td><?= nl2br(htmlspecialchars($kpi['proof_text'])) ?></td>
                                    <td><?= htmlspecialchars($kpi['rating']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>

                    <?php if (!empty($snap['sprints'])): ?>
                        <h3>Sprint Retrospectives</h3>
                        <?php foreach ($snap['sprints'] as $s): ?>
                            <h4>Sprint <?= $s['sprint_number'] ?></h4>
                            <?= nl2p_version($s['content']) ?>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <h3>Evaluation and Reflection</h3>
                    <?= nl2p_version(isset($snap['sections']['evaluation_reflection']['content']) ? $snap['sections']['evaluation_reflection']['content'] : '') ?>

                    <h3>Feedpulse</h3>
                    <?= nl2p_version(isset($snap['sections']['feedpulse']['content']) ? $snap['sections']['feedpulse']['content'] : '') ?>
                </div>
            </div>
        <?php else: ?>
            <h2>Version History</h2>
            <?php if (empty($versions)): ?>
                <div class="empty-state">
                    <p>No versions saved yet.</p>
                    <p>Go to <a href="edit.php">Edit</a> and click "Save & Create Version" to snapshot your document.</p>
                </div>
            <?php else: ?>
                <div class="version-list">
                    <?php foreach ($versions as $v): ?>
                    <div class="version-card">
                        <div class="version-card-header">
                            <h3>Version <?= $v['version_number'] ?></h3>
                            <span class="version-date"><?= htmlspecialchars($v['created_at']) ?></span>
                        </div>
                        <?php if ($v['notes']): ?>
                            <p class="version-notes"><?= htmlspecialchars($v['notes']) ?></p>
                        <?php endif; ?>
                        <div class="version-card-actions">
                            <a href="versions.php?view=<?= $v['id'] ?>" class="btn btn-primary btn-sm">View</a>
                            <a href="versions.php?restore=<?= $v['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Restore this version?')">Restore</a>
                            <a href="versions.php?delete=<?= $v['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this version permanently?')">Delete</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
