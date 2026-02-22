<div class="page" id="page-context">
    <div class="page-header">
        <span>Competence Document</span>
        <span><?= htmlspecialchars($documentDate) ?> (v<?= htmlspecialchars($documentVersion) ?>)</span>
    </div>
    <h2>2. Context &amp; Learning Plan</h2>
    <div class="section-content">
        <?= nl2p(isset($sections['context_learning_plan']['content']) ? $sections['context_learning_plan']['content'] : '') ?>
    </div>
</div>
