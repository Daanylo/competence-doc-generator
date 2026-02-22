<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/helpers.php';

$db = getDb();
extract(loadDocumentData($db));

$activePage = 'edit';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit – Competence Document</title>
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main class="edit-container">
        <form action="save.php" method="POST" enctype="multipart/form-data" id="editForm">
            <input type="hidden" name="document_id" value="<?= $docId ?>">

            <div class="edit-tabs">
                <button type="button" class="tab-btn active" data-tab="general">General</button>
                <button type="button" class="tab-btn" data-tab="persona">Persona</button>
                <button type="button" class="tab-btn" data-tab="context">Context</button>
                <button type="button" class="tab-btn" data-tab="competence">Competence</button>
                <button type="button" class="tab-btn" data-tab="kpi">KPIs</button>
                <button type="button" class="tab-btn" data-tab="sprints">Sprints</button>
                <button type="button" class="tab-btn" data-tab="evaluation">Evaluation</button>
                <button type="button" class="tab-btn" data-tab="feedpulse">Feedpulse</button>
            </div>

            <div class="tab-panel active" data-tab="general">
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
                        <label for="document_version">Version</label>
                        <input type="text" name="document_version" id="document_version" value="<?= htmlspecialchars($documentVersion) ?>" placeholder="e.g. 1.0">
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
            </div>

            <div class="tab-panel" data-tab="persona">
                <section class="edit-section">
                    <h2>1. Persona</h2>
                    <div class="form-group">
                        <textarea name="section_persona" class="rich-field" rows="10" placeholder="Present yourself: name, age, location, interests, MBTI profile, skills, hobbies..."><?= htmlspecialchars(isset($sections['persona']['content']) ? $sections['persona']['content'] : '') ?></textarea>
                    </div>
                </section>
            </div>

            <div class="tab-panel" data-tab="context">
                <section class="edit-section">
                    <h2>2. Context &amp; Learning Plan</h2>
                    <p class="form-hint">Include: A. Learning Objectives, B. Motivation &amp; Purpose, C. Learning Strategy, D. Context Selection</p>
                    <div class="form-group">
                        <textarea name="section_context_learning_plan" class="rich-field" rows="14" placeholder="Define what you want to achieve, why, and how..."><?= htmlspecialchars(isset($sections['context_learning_plan']['content']) ? $sections['context_learning_plan']['content'] : '') ?></textarea>
                    </div>
                </section>
            </div>

            <div class="tab-panel" data-tab="competence">
                <section class="edit-section">
                    <h2>3. Competence Profile</h2>
                    <?php foreach ($profiles as $versionLabel => $allRows):
                        $regularRows = array_values(array_filter($allRows, fn($r) => !$r['is_special']));
                        $specialRows = [];
                        foreach (array_filter($allRows, fn($r) => $r['is_special']) as $r) {
                            $specialRows[$r['row_name']] = $r;
                        }
                        $rowCount = count($regularRows);
                    ?>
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
                                <?php foreach ($regularRows as $i => $row): ?>
                                <tr>
                                    <td class="row-label"><?= htmlspecialchars($row['row_name']) ?></td>
                                    <?php foreach (['analysing','advising','designing','realising','managing'] as $col): ?>
                                    <td class="competence-edit-cell">
                                        <select name="profile[<?= $row['id'] ?>][<?= $col ?>]" class="level-select">
                                            <option value="0" <?= $row[$col] == 0 ? 'selected' : '' ?>>-</option>
                                            <option value="1" <?= $row[$col] == 1 ? 'selected' : '' ?>>1</option>
                                            <option value="2" <?= $row[$col] == 2 ? 'selected' : '' ?>>2</option>
                                            <option value="3" <?= $row[$col] == 3 ? 'selected' : '' ?>>3</option>
                                        </select>
                                        <input type="number" name="profile[<?= $row['id'] ?>][<?= $col ?>_count]" value="<?= (int)$row[$col . '_count'] ?>" min="0" placeholder="#" class="count-input">
                                    </td>
                                    <?php endforeach; ?>
                                    <?php if ($i === 0): ?>
                                        <?php foreach (['Professional Standard', 'Personal Leadership'] as $name): ?>
                                        <?php $sr = isset($specialRows[$name]) ? $specialRows[$name] : null; ?>
                                        <td class="competence-edit-cell special-spanning-cell" rowspan="<?= $rowCount ?>">
                                            <?php if ($sr): ?>
                                            <select name="profile[<?= $sr['id'] ?>][analysing]" class="level-select">
                                                <option value="0" <?= $sr['analysing'] == 0 ? 'selected' : '' ?>>-</option>
                                                <option value="1" <?= $sr['analysing'] == 1 ? 'selected' : '' ?>>1</option>
                                                <option value="2" <?= $sr['analysing'] == 2 ? 'selected' : '' ?>>2</option>
                                                <option value="3" <?= $sr['analysing'] == 3 ? 'selected' : '' ?>>3</option>
                                            </select>
                                            <input type="number" name="profile[<?= $sr['id'] ?>][analysing_count]" value="<?= (int)$sr['analysing_count'] ?>" min="0" placeholder="#" class="count-input">
                                            <?php endif; ?>
                                        </td>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endforeach; ?>
                </section>
            </div>

            <div class="tab-panel" data-tab="kpi">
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
                                    <textarea name="kpi[<?= $i ?>][kpi_description]" class="rich-field rich-field-minimal" rows="3" placeholder="Describe the KPI..."><?= htmlspecialchars($kpi['kpi_description']) ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Proof / Assignments</label>
                                    <textarea name="kpi[<?= $i ?>][proof_text]" class="rich-field rich-field-minimal" rows="3" placeholder="Describe proof..."><?= htmlspecialchars($kpi['proof_text']) ?></textarea>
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
            </div>

            <div class="tab-panel" data-tab="sprints">
                <section class="edit-section">
                    <h2>5. Sprint Retrospectives</h2>
                    <div class="sprint-grid">
                    <?php foreach ($sprints as $sprint): ?>
                    <div class="form-group">
                        <label>Sprint <?= $sprint['sprint_number'] ?></label>
                        <textarea name="sprint[<?= $sprint['sprint_number'] ?>]" class="rich-field" rows="8" placeholder="Reflect on your process, work method, and communication..."><?= htmlspecialchars($sprint['content']) ?></textarea>
                    </div>
                    <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <div class="tab-panel" data-tab="evaluation">
                <section class="edit-section">
                    <h2>6. Evaluation and Reflection</h2>
                    <p class="form-hint">Include reflection on: Responsible, Innovativeness, Resilience</p>
                    <div class="form-group">
                        <textarea name="section_evaluation_reflection" class="rich-field" rows="12" placeholder="Add your evaluation and reflection..."><?= htmlspecialchars(isset($sections['evaluation_reflection']['content']) ? $sections['evaluation_reflection']['content'] : '') ?></textarea>
                    </div>
                </section>
            </div>

            <div class="tab-panel" data-tab="feedpulse">
                <section class="edit-section">
                    <h2>7. Feedpulse</h2>
                    <div class="form-group">
                        <textarea name="section_feedpulse" class="rich-field" rows="8" placeholder="Add feedpulse notes or describe screenshots..."><?= htmlspecialchars(isset($sections['feedpulse']['content']) ? $sections['feedpulse']['content'] : '') ?></textarea>
                    </div>
                </section>
            </div>

            <section class="save-section">
                <div class="form-group">
                    <label for="version_notes">Version Notes (optional)</label>
                    <input type="text" name="version_notes" id="version_notes" placeholder="e.g. Sprint 1 update, Added KPIs...">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </section>

        </form>
    </main>

    <script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
    <script src="app.js"></script>
</body>
</html>
