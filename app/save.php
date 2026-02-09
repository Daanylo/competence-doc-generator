<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: edit.php');
    exit;
}

$db = getDb();
$docId = (int)(isset($_POST['document_id']) ? $_POST['document_id'] : 0);
if (!$docId) {
    header('Location: edit.php');
    exit;
}

$now = date('Y-m-d H:i:s');
$stmt = $db->prepare('UPDATE documents SET updated_at = ? WHERE id = ?');
$stmt->execute([$now, $docId]);

$metaFields = ['student_name', 'document_date', 'student_photo'];
foreach ($metaFields as $key) {
    if (isset($_POST[$key])) {
        $stmt = $db->prepare('UPDATE document_meta SET meta_value = ? WHERE document_id = ? AND meta_key = ?');
        $stmt->execute([$_POST[$key], $docId, $key]);
    }
}

if (!empty($_FILES['photo_upload']['tmp_name'])) {
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $ext = pathinfo($_FILES['photo_upload']['name'], PATHINFO_EXTENSION);
    $filename = 'photo_' . $docId . '_' . time() . '.' . $ext;
    $dest = $uploadDir . $filename;
    if (move_uploaded_file($_FILES['photo_upload']['tmp_name'], $dest)) {
        $photoUrl = 'uploads/' . $filename;
        $stmt = $db->prepare('UPDATE document_meta SET meta_value = ? WHERE document_id = ? AND meta_key = ?');
        $stmt->execute([$photoUrl, $docId, 'student_photo']);
    }
}

$sectionKeys = ['persona', 'context_learning_plan', 'evaluation_reflection', 'feedpulse'];
foreach ($sectionKeys as $key) {
    $fieldName = 'section_' . $key;
    if (isset($_POST[$fieldName])) {
        $stmt = $db->prepare('UPDATE document_sections SET content = ? WHERE document_id = ? AND section_key = ?');
        $stmt->execute([$_POST[$fieldName], $docId, $key]);
    }
}

if (!empty($_POST['profile'])) {
    foreach ($_POST['profile'] as $profileId => $cols) {
        $profileId = (int)$profileId;
        $stmt = $db->prepare('UPDATE competence_profile SET 
            analysing = ?, advising = ?, designing = ?, realising = ?, 
            managing = ?, professional_standard = ?, personal_leadership = ? 
            WHERE id = ? AND document_id = ?');
        $stmt->execute([
            (int)(isset($cols['analysing']) ? $cols['analysing'] : 0),
            (int)(isset($cols['advising']) ? $cols['advising'] : 0),
            (int)(isset($cols['designing']) ? $cols['designing'] : 0),
            (int)(isset($cols['realising']) ? $cols['realising'] : 0),
            (int)(isset($cols['managing']) ? $cols['managing'] : 0),
            (int)(isset($cols['professional_standard']) ? $cols['professional_standard'] : 0),
            (int)(isset($cols['personal_leadership']) ? $cols['personal_leadership'] : 0),
            $profileId,
            $docId,
        ]);
    }
}

if (!empty($_POST['new_profile_version'])) {
    $versionLabel = trim($_POST['new_profile_version']);
    if ($versionLabel !== '') {
        $rows = ['User interaction', 'Business processes', 'Software', 'Hardware', 'Infrastructure'];
        $stmt = $db->prepare('INSERT INTO competence_profile (document_id, version_label, row_name) VALUES (?, ?, ?)');
        foreach ($rows as $row) {
            $stmt->execute([$docId, $versionLabel, $row]);
        }
    }
}

$db->exec("DELETE FROM kpi_entries WHERE document_id = " . $docId);
if (!empty($_POST['kpi'])) {
    $stmt = $db->prepare('INSERT INTO kpi_entries (document_id, kpi_code, kpi_description, proof_text, proof_links, rating, sort_order, is_professional_dev) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $sort = 0;
    foreach ($_POST['kpi'] as $kpi) {
        $code = isset($kpi['kpi_code']) ? trim($kpi['kpi_code']) : '';
        $desc = isset($kpi['kpi_description']) ? trim($kpi['kpi_description']) : '';
        if ($code === '' && $desc === '') continue;
        $stmt->execute([
            $docId,
            $code,
            $desc,
            isset($kpi['proof_text']) ? $kpi['proof_text'] : '',
            isset($kpi['proof_links']) ? $kpi['proof_links'] : '',
            isset($kpi['rating']) ? $kpi['rating'] : '',
            $sort++,
            isset($kpi['is_professional_dev']) ? 1 : 0,
        ]);
    }
}

if (!empty($_POST['sprint'])) {
    foreach ($_POST['sprint'] as $sprintNum => $content) {
        $stmt = $db->prepare('UPDATE sprint_retrospectives SET content = ? WHERE document_id = ? AND sprint_number = ?');
        $stmt->execute([$content, $docId, (int)$sprintNum]);
    }
}

$action = isset($_POST['action']) ? $_POST['action'] : 'save';
if ($action === 'save_version') {
    $snapshot = json_encode(createSnapshot($db, $docId));
    $notes = isset($_POST['version_notes']) ? $_POST['version_notes'] : '';
    $stmt = $db->prepare('SELECT MAX(version_number) as max_ver FROM versions WHERE document_id = ?');
    $stmt->execute([$docId]);
    $row = $stmt->fetch();
    $lastVersion = $row ? $row['max_ver'] : 0;
    $newVersion = ($lastVersion ? $lastVersion : 0) + 1;

    $stmt = $db->prepare('INSERT INTO versions (document_id, version_number, snapshot, notes, created_at) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$docId, $newVersion, $snapshot, $notes, date('Y-m-d H:i:s')]);

    header('Location: edit.php?saved=1&version=' . $newVersion);
} else {
    header('Location: edit.php?saved=1');
}
exit;
