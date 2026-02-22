<div class="page" id="page-competence">
    <div class="page-header">
        <span>Competence Document</span>
        <span><?= htmlspecialchars($documentDate) ?> (v<?= htmlspecialchars($documentVersion) ?>)</span>
    </div>
    <h2>3. Competence Profile</h2>
    <?php foreach ($profiles as $versionLabel => $allRows):
        $regularRows = array_values(array_filter($allRows, fn($r) => !$r['is_special']));
        $specialRows = [];
        foreach (array_filter($allRows, fn($r) => $r['is_special']) as $r) {
            $specialRows[$r['row_name']] = $r;
        }
        $rowCount = count($regularRows);
    ?>
        <h3><?= htmlspecialchars($versionLabel) ?></h3>
        <table class="competence-table">
            <thead>
                <tr>
                    <th></th>
                    <th>Analysing</th>
                    <th>Advising</th>
                    <th>Designing</th>
                    <th>Realising</th>
                    <th>Managing</th>
                    <th>Prof. Standard</th>
                    <th>Personal Leadership</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($regularRows as $i => $row): ?>
                <tr>
                    <td class="row-label"><?= htmlspecialchars($row['row_name']) ?></td>
                    <?php foreach (['analysing','advising','designing','realising','managing'] as $col): ?>
                    <td class="<?= levelClass($row[$col]) ?>"><?= $row[$col] > 0 && $row[$col . '_count'] > 0 ? $row[$col . '_count'] : '' ?></td>
                    <?php endforeach; ?>
                    <?php if ($i === 0): ?>
                        <?php foreach (['Professional Standard', 'Personal Leadership'] as $name): ?>
                        <?php $sr = isset($specialRows[$name]) ? $specialRows[$name] : null; ?>
                        <td class="<?= $sr ? levelClass($sr['analysing']) : 'level-0' ?> special-spanning-cell" rowspan="<?= $rowCount ?>">
                            <?= $sr && $sr['analysing'] > 0 && $sr['analysing_count'] > 0 ? $sr['analysing_count'] : '' ?>
                        </td>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>
    <div class="level-legend">
        <span class="legend-item"><span class="legend-box level-1"></span> Level 1</span>
        <span class="legend-item"><span class="legend-box level-2"></span> Level 2</span>
        <span class="legend-item"><span class="legend-box level-3"></span> Level 3</span>
    </div>
</div>
