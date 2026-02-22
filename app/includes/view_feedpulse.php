<div class="page" id="page-feedpulse">
    <div class="page-header">
        <span>Competence Document</span>
        <span><?= htmlspecialchars($documentDate) ?> (v<?= htmlspecialchars($documentVersion) ?>)</span>
    </div>
    <h2>7. Feedpulse</h2>
    <div class="section-content">
        <?= nl2p(isset($sections['feedpulse']['content']) ? $sections['feedpulse']['content'] : '') ?>
    </div>
</div>
