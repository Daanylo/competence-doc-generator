<nav class="top-bar">
    <div class="nav-left">
        <h1 class="nav-title">Competence Document</h1>
    </div>
    <div class="nav-right">
        <a href="index.php" class="btn btn-nav <?= $activePage === 'view' ? 'active' : '' ?>">View</a>
        <a href="edit.php" class="btn btn-nav <?= $activePage === 'edit' ? 'active' : '' ?>">Edit</a>
        <a href="versions.php" class="btn btn-nav <?= $activePage === 'versions' ? 'active' : '' ?>">Versions (<?= count($versions) ?>)</a>
        <a href="export.php" class="btn btn-nav <?= $activePage === 'export' ? 'active' : '' ?>">Export PDF</a>
    </div>
</nav>
