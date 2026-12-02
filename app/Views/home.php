<?php
/**
 * @var array $units
 * @var int $selectedId
 * @var array $data
 */

$pageTitle = 'Polling unit results';
require __DIR__ . '/partials/header.php';
?>

<section class="page-heading">
    <div>
        <p class="eyebrow">QUESTION 1</p>
        <h1>Polling unit results</h1>
        <p class="muted">Choose a polling unit to view the party scores recorded for it.</p>
    </div>
</section>

<section class="panel">
    <form method="get" class="filter-form">
        <input type="hidden" name="page" value="home">
        <label for="unit">Polling unit</label>
        <select name="unit" id="unit" required>
            <option value="">Select a polling unit</option>
            <?php foreach ($units as $unit): ?>
                <option value="<?= (int) $unit['uniqueid'] ?>" <?= $selectedId === (int) $unit['uniqueid'] ? 'selected' : '' ?>>
                    <?= e($unit['polling_unit_number'] ?: 'PU #' . $unit['uniqueid']) ?> — <?= e($unit['polling_unit_name']) ?> (<?= e($unit['lga_name']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <button class="button" type="submit">View results</button>
    </form>
</section>

<?php if ($selectedId && $data['unit']): ?>
    <section class="panel results-panel">
        <div class="section-title">
            <div>
                <p class="eyebrow">RESULT SUMMARY</p>
                <h2><?= e($data['unit']['polling_unit_name'] ?: $data['unit']['polling_unit_number']) ?></h2>
                <p class="muted"><?= e($data['unit']['ward_name'] ?? 'Ward not listed') ?> · <?= e($data['unit']['lga_name']) ?></p>
            </div>
            <span class="tag">Polling unit #<?= (int) $data['unit']['uniqueid'] ?></span>
        </div>
        <?php if ($data['results']): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Party</th>
                            <th class="number">Votes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $total = 0;
                        foreach ($data['results'] as $result): $total += (int) $result['party_score']; ?>
                            <tr>
                                <td><span class="party-dot"></span><?= e($result['party_abbreviation']) ?></td>
                                <td class="number"><?= number_format((int) $result['party_score']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total votes recorded</th>
                            <th class="number"><?= number_format($total) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">No announced party results were found for this polling unit.</div>
        <?php endif; ?>
    </section>
<?php elseif ($selectedId): ?>
    <div class="notice warning">That polling unit was not found in the Delta State records.</div>
<?php else: ?>
    <div class="empty-state">Select a polling unit above to see its results.</div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>