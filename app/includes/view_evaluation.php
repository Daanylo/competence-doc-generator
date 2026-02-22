<div class="page" id="page-evaluation">
    <div class="page-header">
        <span>Competence Document</span>
        <span><?= htmlspecialchars($documentDate) ?> (v<?= htmlspecialchars($documentVersion) ?>)</span>
    </div>
    <h2>6. Evaluation and Reflection</h2>
    <div class="section-content">
        <?= nl2p(isset($sections['evaluation_reflection']['content']) ? $sections['evaluation_reflection']['content'] : '') ?>
    </div>
</div>
