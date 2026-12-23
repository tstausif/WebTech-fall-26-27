<div class="field">
    <label for="height"> Height (cm): </label>
    <input type="number" id="height" name="height" min="<?= Validator::HEIGHT_CM[0] ?>" max="<?= Validator::HEIGHT_CM[1] ?>" value="<?= e($user['height_cm']) ?>" placeholder="e.g. 170" required>
    <span class="error" data-error="height"></span>
</div>
