<?php foreach (Goal::OPTIONS as $goal): ?>
    <label> <input type="checkbox" name="goals[]" value="<?= $goal ?>" <?= in_array($goal, $goals, true) ? 'checked' : '' ?>> <?= $goal ?> </label>
<?php endforeach; ?>
<span class="error" data-error="goals"></span>
