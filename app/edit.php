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

$studentName = isset($meta['student_name']) ? $meta['student_name'] : '';
$documentDate = isset($meta['document_date']) ? $meta['document_date'] : date('d-m-Y');
$studentPhoto = isset($meta['student_photo']) ? $meta['student_photo'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit – Competence Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="top-bar">
        <div class="nav-left">
            <h1 class="nav-title">Competence Document</h1>
        </div>
        <div class="nav-right">
            <a href="index.php" class="btn btn-nav">View</a>
            <a href="edit.php" class="btn btn-nav active">Edit</a>
            <a href="versions.php" class="btn btn-nav">Versions (<?= count($versions) ?>)</a>
            <a href="export.php" class="btn btn-nav">Export PDF</a>
        </div>
    </nav>

    <main class="edit-container">
        <form action="save.php" method="POST" enctype="multipart/form-data" id="editForm">
            <input type="hidden" name="document_id" value="<?= $docId ?>">

            <section class="edit-section">
                <h2>General Information</h2>
                <div class="form-group">
                    <label for="student_name">Student Name</label>
                    <input type="text" name="student_name" id="student_name" value="<?= htmlspecialchars($studentName) ?>" placeholder="Your full name">
                </div>
                <div class="form-group">
                    <label for="document_date">Document Date</label>
                    <input type="text" name="document_date" id="document_date" value="<?= htmlspecialchars($documentDate) ?>" placeholder="dd-mm-yyyy">
                </div>
                <div class="form-group">
                    <label for="student_photo">Photo URL (or upload below)</label>
                    <input type="text" name="student_photo" id="student_photo" value="<?= htmlspecialchars($studentPhoto) ?>" placeholder="URL to your photo">
                </div>
                <div class="form-group">
                    <label for="photo_upload">Upload Photo</label>
                    <input type="file" name="photo_upload" id="photo_upload" accept="image/*">
                </div>
            </section>

            <section class="edit-section">
                <h2>1. Persona</h2>
                <div class="form-group">
                    <textarea name="section_persona" rows="12" placeholder="Present yourself: name, age, location, interests, MBTI profile, skills, hobbies..."><?= htmlspecialchars(isset($sections['persona']['content']) ? $sections['persona']['content'] : '') ?></textarea>
                </div>
            </section>

            <section class="edit-section">
                <h2>2. Context & Learning Plan</h2>
                <p class="form-hint">Include: A. Learning Objectives, B. Motivation & Purpose, C. Learning Strategy, D. Context Selection</p>
                <div class="form-group">
                    <textarea name="section_context_learning_plan" rows="20" placeholder="Define what you want to achieve, why, and how..."><?= htmlspecialchars(isset($sections['context_learning_plan']['content']) ? $sections['context_learning_plan']['content'] : '') ?></textarea>
                </div>
            </section>

            <section class="edit-section">
                <h2>3. Competence Profile</h2>
                <?php foreach ($profiles as $versionLabel => $rows): ?>
                    <h3><?= htmlspecialchars($versionLabel) ?></h3>
                    <table class="competence-table edit-competence-table">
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
                                <?php foreach (['analysing','advising','designing','realising','managing','professional_standard','personal_leadership'] as $col): ?>
                                <td>
                                    <select name="profile[<?= $row['id'] ?>][<?= $col ?>]">
                                        <option value="0" <?= $row[$col] == 0 ? 'selected' : '' ?>>-</option>
                                        <option value="1" <?= $row[$col] == 1 ? 'selected' : '' ?>>1</option>
                                        <option value="2" <?= $row[$col] == 2 ? 'selected' : '' ?>>2</option>
                                        <option value="3" <?= $row[$col] == 3 ? 'selected' : '' ?>>3</option>
                                    </select>
                                </td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endforeach; ?>

                <div class="form-actions-inline">
                    <button type="button" class="btn btn-secondary" id="addProfileVersion">+ Add Profile Version</button>
                </div>
                <div id="newProfileContainer"></div>
            </section>

            <section class="edit-section">
                <h2>4. KPI-table with Proof</h2>
                <div id="kpiContainer">
                    <?php if (empty($kpis)): ?>
                        <p class="form-hint">No KPIs yet. Add one below.</p>
                    <?php else: ?>
                        <?php foreach ($kpis as $i => $kpi): ?>
                        <div class="kpi-entry" data-index="<?= $i ?>">
                            <div class="kpi-entry-header">
                                <strong>KPI #<?= $i + 1 ?></strong>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="kpi[<?= $i ?>][is_professional_dev]" value="1" <?= $kpi['is_professional_dev'] ? 'checked' : '' ?>>
                                    Professional Development
                                </label>
                                <button type="button" class="btn btn-danger btn-sm remove-kpi">Remove</button>
                            </div>
                            <div class="form-row">
                                <div class="form-group flex-1">
                                    <label>KPI Code</label>
                                    <input type="text" name="kpi[<?= $i ?>][kpi_code]" value="<?= htmlspecialchars($kpi['kpi_code']) ?>" placeholder="e.g. H. Analyse 2">
                                </div>
                                <div class="form-group flex-1">
                                    <label>Rating</label>
                                    <input type="text" name="kpi[<?= $i ?>][rating]" value="<?= htmlspecialchars($kpi['rating']) ?>" placeholder="e.g. G, S, O">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>KPI Description</label>
                                <textarea name="kpi[<?= $i ?>][kpi_description]" rows="3" placeholder="Describe the KPI..."><?= htmlspecialchars($kpi['kpi_description']) ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Proof / Assignments</label>
                                <textarea name="kpi[<?= $i ?>][proof_text]" rows="3" placeholder="Describe proof..."><?= htmlspecialchars($kpi['proof_text']) ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Proof Links (one per line)</label>
                                <textarea name="kpi[<?= $i ?>][proof_links]" rows="2" placeholder="https://..."><?= htmlspecialchars($kpi['proof_links']) ?></textarea>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn btn-secondary" id="addKpi">+ Add KPI</button>
            </section>

            <section class="edit-section">
                <h2>5. Sprint Retrospectives</h2>
                <?php foreach ($sprints as $sprint): ?>
                <div class="form-group">
                    <label>Sprint <?= $sprint['sprint_number'] ?></label>
                    <textarea name="sprint[<?= $sprint['sprint_number'] ?>]" rows="8" placeholder="Reflect on your process, work method, and communication..."><?= htmlspecialchars($sprint['content']) ?></textarea>
                </div>
                <?php endforeach; ?>
            </section>

            <section class="edit-section">
                <h2>6. Evaluation and Reflection</h2>
                <p class="form-hint">Include reflection on: Responsible, Innovativeness, Resilience</p>
                <div class="form-group">
                    <textarea name="section_evaluation_reflection" rows="15" placeholder="Add your evaluation and reflection..."><?= htmlspecialchars(isset($sections['evaluation_reflection']['content']) ? $sections['evaluation_reflection']['content'] : '') ?></textarea>
                </div>
            </section>

            <section class="edit-section">
                <h2>7. Feedpulse</h2>
                <div class="form-group">
                    <textarea name="section_feedpulse" rows="5" placeholder="Add feedpulse notes or describe screenshots..."><?= htmlspecialchars(isset($sections['feedpulse']['content']) ? $sections['feedpulse']['content'] : '') ?></textarea>
                </div>
            </section>

            <section class="edit-section save-section">
                <div class="form-group">
                    <label for="version_notes">Version Notes (optional – saves a version snapshot)</label>
                    <input type="text" name="version_notes" id="version_notes" placeholder="e.g. Sprint 1 update, Added KPIs...">
                </div>
                <div class="form-actions">
                    <button type="submit" name="action" value="save" class="btn btn-primary">Save</button>
                    <button type="submit" name="action" value="save_version" class="btn btn-success">Save & Create Version</button>
                </div>
            </section>
        </form>
    </main>

    <script src="app.js"></script>
</body>
</html>
