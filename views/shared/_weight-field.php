<div class="field">
    <label for="weight"> Weight (kg): </label>
    <input type="number" id="weight" name="weight" min="<?= Validator::WEIGHT_KG[0] ?>" max="<?= Validator::WEIGHT_KG[1] ?>" step="0.1" value="<?= e($weight) ?>" placeholder="e.g. 68" required>
    <span class="error" data-error="weight"></span>
</div>
