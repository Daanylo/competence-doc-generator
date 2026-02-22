<?php

function nl2p($text, $placeholder = '') {
    if (trim($text) === '') {
        return $placeholder ? '<p class="placeholder">' . htmlspecialchars($placeholder) . '</p>' : '';
    }
    if (strpos($text, '<') !== false) return $text;
    $paragraphs = preg_split('/\n{2,}/', trim($text));
    $html = '';
    foreach ($paragraphs as $p) {
        $html .= '<p>' . nl2br(htmlspecialchars(trim($p))) . '</p>';
    }
    return $html;
}

function render_rich($text) {
    if (trim($text) === '') return '';
    if (strpos($text, '<') !== false) return $text;
    return nl2br(htmlspecialchars($text));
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

function loadDocumentData($db) {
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

    $storedVersion = isset($meta['document_version']) ? trim($meta['document_version']) : '';
    if ($storedVersion !== '') {
        $documentVersion = $storedVersion;
    } elseif (!empty($versions) && !empty($versions[0]['version_label']) && is_numeric($versions[0]['version_label'])) {
        $documentVersion = sprintf('%.1f', floatval($versions[0]['version_label']) + 0.1);
    } else {
        $documentVersion = '1.0';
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

    return compact(
        'docId', 'meta', 'sections', 'profiles', 'kpis',
        'sprints', 'versions', 'studentName', 'documentDate',
        'studentPhoto', 'documentVersion', 'regularKpis', 'profKpis'
    );
}
