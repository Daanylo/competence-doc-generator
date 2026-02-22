<div class="page" id="page-sprints">
    <div class="page-header">
        <span>Competence Document</span>
        <span><?= htmlspecialchars($documentDate) ?> (v<?= htmlspecialchars($documentVersion) ?>)</span>
    </div>
    <h2>5. Sprint Retrospectives</h2>
    <?php foreach ($sprints as $sprint): ?>
        <h3>Sprint <?= $sprint['sprint_number'] ?></h3>
        <div class="section-content">
            <?= nl2p($sprint['content']) ?>
        </div>
    <?php endforeach; ?>
</div>
