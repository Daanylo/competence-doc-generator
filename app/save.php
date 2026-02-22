<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';

try {
    $db = getDb();

    $docId = (int)(isset($_POST['document_id']) ? $_POST['document_id'] : 0);
    if (!$docId) {
        echo json_encode(['ok' => false, 'error' => 'Missing document_id']);
        exit;
    }

    $now = date('Y-m-d H:i:s');
    $stmt = $db->prepare('UPDATE documents SET updated_at = ? WHERE id = ?');
    $stmt->execute([$now, $docId]);

    $metaFields = ['student_name', 'document_date', 'student_photo', 'document_version'];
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
        $stmtRegular = $db->prepare('UPDATE competence_profile SET
            analysing = ?, analysing_count = ?,
            advising = ?, advising_count = ?,
            designing = ?, designing_count = ?,
            realising = ?, realising_count = ?,
            managing = ?, managing_count = ?
            WHERE id = ? AND document_id = ? AND is_special = 0');
        $stmtSpecial = $db->prepare('UPDATE competence_profile SET
            analysing = ?, analysing_count = ?
            WHERE id = ? AND document_id = ? AND is_special = 1');

        foreach ($_POST['profile'] as $profileId => $cols) {
            $profileId = (int)$profileId;
            $g = fn($k) => (int)(isset($cols[$k]) ? $cols[$k] : 0);
            $stmtRegular->execute([
                $g('analysing'), $g('analysing_count'),
                $g('advising'),  $g('advising_count'),
                $g('designing'), $g('designing_count'),
                $g('realising'), $g('realising_count'),
                $g('managing'),  $g('managing_count'),
                $profileId, $docId,
            ]);
            $stmtSpecial->execute([
                $g('analysing'), $g('analysing_count'),
                $profileId, $docId,
            ]);
        }
    }

    $stmt = $db->prepare('DELETE FROM kpi_entries WHERE document_id = ?');
    $stmt->execute([$docId]);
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

    $label = isset($_POST['document_version']) ? trim($_POST['document_version']) : '';
    $overwrite = !empty($_POST['overwrite']);
    $notes = isset($_POST['version_notes']) ? trim($_POST['version_notes']) : '';

    if ($label === '') {
        echo json_encode(['ok' => false, 'error' => 'Please enter a version number in the General tab.']);
        exit;
    }

    $checkStmt = $db->prepare('SELECT id FROM versions WHERE document_id = ? AND version_label = ?');
    $checkStmt->execute([$docId, $label]);
    $existing = $checkStmt->fetch();

    if ($existing && !$overwrite) {
        echo json_encode(['ok' => false, 'exists' => true, 'label' => $label]);
        exit;
    }

    $snapshot = json_encode(createSnapshot($db, $docId));
    if ($existing) {
        $stmt = $db->prepare('UPDATE versions SET snapshot = ?, notes = ?, created_at = ? WHERE id = ?');
        $stmt->execute([$snapshot, $notes, date('Y-m-d H:i:s'), $existing['id']]);
    } else {
        $maxStmt = $db->prepare('SELECT MAX(version_number) as max_ver FROM versions WHERE document_id = ?');
        $maxStmt->execute([$docId]);
        $row = $maxStmt->fetch();
        $nextNum = $row ? (int)$row['max_ver'] + 1 : 1;
        $stmt = $db->prepare('INSERT INTO versions (document_id, version_number, version_label, snapshot, notes, created_at) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$docId, $nextNum, $label, $snapshot, $notes, date('Y-m-d H:i:s')]);
    }

    echo json_encode(['ok' => true]);

} catch (Exception $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
exit;
