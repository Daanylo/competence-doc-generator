<div class="page" id="page-kpi">
    <div class="page-header">
        <span>Competence Document</span>
        <span><?= htmlspecialchars($documentDate) ?> (v<?= htmlspecialchars($documentVersion) ?>)</span>
    </div>
    <h2>4. KPI-table with Proof</h2>
    <?php if (empty($kpis)): ?>
        <p class="placeholder">No KPIs added yet. Click edit to add KPIs.</p>
    <?php else: ?>
        <table class="kpi-table">
            <thead>
                <tr><th>KPI</th><th>Proof</th><th>Rating</th></tr>
            </thead>
            <tbody>
                <?php foreach ($regularKpis as $kpi): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($kpi['kpi_code']) ?></strong><br>
                        <?= render_rich($kpi['kpi_description']) ?>
                    </td>
                    <td>
                        <?= render_rich($kpi['proof_text']) ?>
                        <?php if ($kpi['proof_links']): ?>
                            <?php foreach (explode("\n", $kpi['proof_links']) as $link): ?>
                                <?php if (trim($link)): ?>
                                    <br><a href="<?= htmlspecialchars(trim($link)) ?>" target="_blank"><?= htmlspecialchars(trim($link)) ?></a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>
                    <td class="rating-cell"><?= htmlspecialchars($kpi['rating']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!empty($profKpis)): ?>
                <tr class="kpi-section-header">
                    <td colspan="3"><strong>Professional Development</strong></td>
                </tr>
                <?php foreach ($profKpis as $kpi): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($kpi['kpi_code']) ?></strong><br>
                        <?= render_rich($kpi['kpi_description']) ?>
                    </td>
                    <td>
                        <?= render_rich($kpi['proof_text']) ?>
                        <?php if ($kpi['proof_links']): ?>
                            <?php foreach (explode("\n", $kpi['proof_links']) as $link): ?>
                                <?php if (trim($link)): ?>
                                    <br><a href="<?= htmlspecialchars(trim($link)) ?>" target="_blank"><?= htmlspecialchars(trim($link)) ?></a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>
                    <td class="rating-cell"><?= htmlspecialchars($kpi['rating']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
