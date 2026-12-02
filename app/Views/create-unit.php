<?php
$pageTitle = 'Add polling unit results';
$errors = take_flash('form_errors') ?? [];
$old = take_flash('old_input') ?? [];
$flash = take_flash('flash');
require __DIR__ . '/partials/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">QUESTION 3</p><h1>Record a new polling unit</h1><p class="muted">Add the polling-unit details and enter a score for each party.</p></div>
</section>
<?php if ($flash): ?><div class="notice success"><?= e($flash) ?></div><?php endif; ?>
<?php if ($errors): ?><div class="notice warning"><strong>Please check the following:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="?page=store" class="panel form-panel">
    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
    <h2>Polling-unit information</h2>
    <div class="form-grid">
        <div class="field"><label for="lga_id">Local government area *</label>
            <select name="lga_id" id="lga_id" data-ward-url="?page=wards" required>
                <option value="">Select an LGA</option>
                <?php foreach ($lgas as $lga): ?><option value="<?= (int) $lga['lga_id'] ?>" <?= (int)($old['lga_id'] ?? $selectedLga) === (int)$lga['lga_id'] ? 'selected' : '' ?>><?= e($lga['lga_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="field"><label for="ward_uniqueid">Ward *</label>
            <select name="ward_uniqueid" id="ward_uniqueid" required>
                <option value="">Choose an LGA first</option>
                <?php foreach ($wards as $ward): ?><option value="<?= (int)$ward['uniqueid'] ?>" <?= (int)($old['ward_uniqueid'] ?? 0) === (int)$ward['uniqueid'] ? 'selected' : '' ?>><?= e($ward['ward_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="field"><label for="polling_unit_id">Polling-unit ID *</label><input type="number" min="0" id="polling_unit_id" name="polling_unit_id" value="<?= e($old['polling_unit_id'] ?? '') ?>" required></div>
        <div class="field"><label for="polling_unit_number">Polling-unit number *</label><input id="polling_unit_number" name="polling_unit_number" value="<?= e($old['polling_unit_number'] ?? '') ?>" placeholder="e.g. DT2501001" required></div>
        <div class="field full"><label for="polling_unit_name">Polling-unit name *</label><input id="polling_unit_name" name="polling_unit_name" value="<?= e($old['polling_unit_name'] ?? '') ?>" required></div>
        <div class="field full"><label for="polling_unit_description">Description (optional)</label><textarea id="polling_unit_description" name="polling_unit_description" rows="2"><?= e($old['polling_unit_description'] ?? '') ?></textarea></div>
    </div>
    <div class="form-divider"></div>
    <div class="section-title"><div><h2>Party scores</h2><p class="muted">Enter a whole number for every listed party. Use 0 where no votes were recorded.</p></div></div>
    <div class="score-grid">
        <?php foreach ($parties as $party): ?>
        <div class="field score-field"><label for="score_<?= e($party['partyid']) ?>"><?= e($party['partyname']) ?></label><input type="number" min="0" step="1" id="score_<?= e($party['partyid']) ?>" name="scores[<?= e($party['partyid']) ?>]" value="<?= e($old['scores'][$party['partyid']] ?? '0') ?>" required></div>
        <?php endforeach; ?>
    </div>
    <div class="form-actions"><button class="button" type="submit">Save polling-unit results</button><span class="muted small">All fields marked * are required.</span></div>
</form>
<?php require __DIR__ . '/partials/footer.php'; ?>
