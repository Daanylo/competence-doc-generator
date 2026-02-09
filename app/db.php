<?php

function getDb() {
    $dbPath = __DIR__ . '/data/competence.db';
    $dir = dirname($dbPath);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $isNew = !file_exists($dbPath);
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA journal_mode=WAL');
    $db->exec('PRAGMA foreign_keys=ON');

    if ($isNew) {
        initSchema($db);
    }

    return $db;
}

function initSchema($db) {
    $db->exec('
        CREATE TABLE IF NOT EXISTS documents (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            created_at TEXT,
            updated_at TEXT
        )
    ');
    $db->exec('
        CREATE TABLE IF NOT EXISTS document_sections (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            document_id INTEGER NOT NULL,
            section_key TEXT NOT NULL,
            title TEXT NOT NULL,
            content TEXT NOT NULL DEFAULT "",
            sort_order INTEGER NOT NULL DEFAULT 0,
            FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
        )
    ');
    $db->exec('
        CREATE TABLE IF NOT EXISTS document_meta (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            document_id INTEGER NOT NULL,
            meta_key TEXT NOT NULL,
            meta_value TEXT NOT NULL DEFAULT "",
            FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
        )
    ');
    $db->exec('
        CREATE TABLE IF NOT EXISTS competence_profile (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            document_id INTEGER NOT NULL,
            version_label TEXT NOT NULL DEFAULT "Current",
            row_name TEXT NOT NULL,
            analysing INTEGER DEFAULT 0,
            advising INTEGER DEFAULT 0,
            designing INTEGER DEFAULT 0,
            realising INTEGER DEFAULT 0,
            managing INTEGER DEFAULT 0,
            professional_standard INTEGER DEFAULT 0,
            personal_leadership INTEGER DEFAULT 0,
            FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
        )
    ');
    $db->exec('
        CREATE TABLE IF NOT EXISTS kpi_entries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            document_id INTEGER NOT NULL,
            kpi_code TEXT NOT NULL,
            kpi_description TEXT NOT NULL DEFAULT "",
            proof_text TEXT NOT NULL DEFAULT "",
            proof_links TEXT NOT NULL DEFAULT "",
            rating TEXT NOT NULL DEFAULT "",
            sort_order INTEGER NOT NULL DEFAULT 0,
            is_professional_dev INTEGER NOT NULL DEFAULT 0,
            FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
        )
    ');
    $db->exec('
        CREATE TABLE IF NOT EXISTS sprint_retrospectives (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            document_id INTEGER NOT NULL,
            sprint_number INTEGER NOT NULL,
            content TEXT NOT NULL DEFAULT "",
            FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
        )
    ');
    $db->exec('
        CREATE TABLE IF NOT EXISTS versions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            document_id INTEGER NOT NULL,
            version_number INTEGER NOT NULL,
            snapshot TEXT NOT NULL,
            notes TEXT NOT NULL DEFAULT "",
            created_at TEXT,
            FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
        )
    ');
}

function getOrCreateDocument($db) {
    $stmt = $db->query('SELECT id FROM documents ORDER BY id LIMIT 1');
    $row = $stmt->fetch();
    if ($row) {
        return (int)$row['id'];
    }

    $now = date('Y-m-d H:i:s');
    $stmt = $db->prepare('INSERT INTO documents (created_at, updated_at) VALUES (?, ?)');
    $stmt->execute([$now, $now]);
    $docId = (int)$db->lastInsertId();

    $sections = [
        ['persona', 'Persona', 1],
        ['context_learning_plan', 'Context & Learning Plan', 2],
        ['evaluation_reflection', 'Evaluation and Reflection', 6],
        ['feedpulse', 'Feedpulse', 7],
    ];

    $stmt = $db->prepare('INSERT INTO document_sections (document_id, section_key, title, sort_order) VALUES (?, ?, ?, ?)');
    foreach ($sections as $s) {
        $stmt->execute([$docId, $s[0], $s[1], $s[2]]);
    }

    $meta = [
        ['student_name', ''],
        ['student_photo', ''],
        ['document_date', date('d-m-Y')],
    ];
    $stmt = $db->prepare('INSERT INTO document_meta (document_id, meta_key, meta_value) VALUES (?, ?, ?)');
    foreach ($meta as $m) {
        $stmt->execute([$docId, $m[0], $m[1]]);
    }

    $rows = ['User interaction', 'Business processes', 'Software', 'Hardware', 'Infrastructure'];
    $profiles = ['Current', 'Intended Development V1'];
    $stmt = $db->prepare('INSERT INTO competence_profile (document_id, version_label, row_name) VALUES (?, ?, ?)');
    foreach ($profiles as $ver) {
        foreach ($rows as $row) {
            $stmt->execute([$docId, $ver, $row]);
        }
    }

    $stmt = $db->prepare('INSERT INTO sprint_retrospectives (document_id, sprint_number, content) VALUES (?, ?, "")');
    for ($i = 1; $i <= 5; $i++) {
        $stmt->execute([$docId, $i]);
    }

    return $docId;
}

function getMeta($db, $docId) {
    $meta = [];
    $stmt = $db->prepare('SELECT meta_key, meta_value FROM document_meta WHERE document_id = ?');
    $stmt->execute([$docId]);
    while ($row = $stmt->fetch()) {
        $meta[$row['meta_key']] = $row['meta_value'];
    }
    return $meta;
}

function getSections($db, $docId) {
    $sections = [];
    $stmt = $db->prepare('SELECT * FROM document_sections WHERE document_id = ? ORDER BY sort_order');
    $stmt->execute([$docId]);
    while ($row = $stmt->fetch()) {
        $sections[$row['section_key']] = $row;
    }
    return $sections;
}

function getCompetenceProfiles($db, $docId) {
    $profiles = [];
    $stmt = $db->prepare('SELECT * FROM competence_profile WHERE document_id = ? ORDER BY id');
    $stmt->execute([$docId]);
    while ($row = $stmt->fetch()) {
        $profiles[$row['version_label']][] = $row;
    }
    return $profiles;
}

function getKpis($db, $docId) {
    $kpis = [];
    $stmt = $db->prepare('SELECT * FROM kpi_entries WHERE document_id = ? ORDER BY is_professional_dev, sort_order');
    $stmt->execute([$docId]);
    while ($row = $stmt->fetch()) {
        $kpis[] = $row;
    }
    return $kpis;
}

function getSprints($db, $docId) {
    $sprints = [];
    $stmt = $db->prepare('SELECT * FROM sprint_retrospectives WHERE document_id = ? ORDER BY sprint_number');
    $stmt->execute([$docId]);
    while ($row = $stmt->fetch()) {
        $sprints[] = $row;
    }
    return $sprints;
}

function getVersions($db, $docId) {
    $versions = [];
    $stmt = $db->prepare('SELECT id, version_number, notes, created_at FROM versions WHERE document_id = ? ORDER BY version_number DESC');
    $stmt->execute([$docId]);
    while ($row = $stmt->fetch()) {
        $versions[] = $row;
    }
    return $versions;
}

function createSnapshot($db, $docId) {
    return [
        'meta' => getMeta($db, $docId),
        'sections' => getSections($db, $docId),
        'profiles' => getCompetenceProfiles($db, $docId),
        'kpis' => getKpis($db, $docId),
        'sprints' => getSprints($db, $docId),
    ];
}
