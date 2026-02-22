<div class="page" id="page-persona">
    <div class="page-header">
        <span>Competence Document</span>
        <span><?= htmlspecialchars($documentDate) ?> (v<?= htmlspecialchars($documentVersion) ?>)</span>
    </div>
    <h2>1. Persona</h2>
    <?php if (!empty($meta['student_photo'])): ?>
        <img src="<?= htmlspecialchars($meta['student_photo']) ?>" alt="Student photo" class="persona-photo">
    <?php endif; ?>
    <div class="section-content">
        <?= nl2p(isset($sections['persona']['content']) ? $sections['persona']['content'] : '') ?>
    </div>
</div>
