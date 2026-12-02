<?php $pageTitle = 'Local government totals'; require __DIR__ . '/partials/header.php'; ?>
<section class="page-heading">
    <div>
        <p class="eyebrow">QUESTION 2</p>
        <h1>Local government totals</h1>
        <p class="muted">Totals are calculated from individual polling-unit results, not the announced LGA table.</p>
    </div>
</section>
<section class="panel">
    <form method="get" class="filter-form">
        <input type="hidden" name="page" value="lga">
        <label for="lga">Local government area</label>
        <select name="lga" id="lga" required>
            <option value="">Select an LGA</option>
            <?php foreach ($lgas as $lga): ?>
                <option value="<?= (int) $lga['lga_id'] ?>" <?= $selectedLga === (int) $lga['lga_id'] ? 'selected' : '' ?>><?= e($lga['lga_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="button" type="submit">Calculate totals</button>
    </form>
</section>
<?php if ($selectedLga && $data['lga']): ?>
<section class="panel results-panel">
    <div class="section-title">
        <div><p class="eyebrow">AGGREGATED RESULTS</p><h2><?= e($data['lga']['lga_name']) ?></h2><p class="muted"><?= number_format($data['unit_count']) ?> polling units in the database</p></div>
        <span class="tag">Delta State</span>
    </div>
    <?php if ($data['results']): ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Party</th><th class="number">Total votes</th></tr></thead>
        <tbody><?php $grandTotal = 0; foreach ($data['results'] as $result): $grandTotal += (int) $result['total_score']; ?>
            <tr><td><span class="party-dot"></span><?= e($result['party_abbreviation']) ?></td><td class="number"><?= number_format((int) $result['total_score']) ?></td></tr>
        <?php endforeach; ?></tbody>
        <tfoot><tr><th>Total votes across parties</th><th class="number"><?= number_format($grandTotal) ?></th></tr></tfoot>
    </table></div>
    <?php else: ?><div class="empty-state">No polling-unit results are available for this LGA yet.</div><?php endif; ?>
</section>
<?php elseif ($selectedLga): ?><div class="notice warning">The selected LGA was not found in Delta State.</div>
<?php else: ?><div class="empty-state">Choose an LGA to calculate its party totals.</div><?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
