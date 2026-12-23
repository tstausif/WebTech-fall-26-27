<?php /* Shared by: add a meal, edit a meal, and meal ideas (which have no date: $withDate = false). */ ?>
<div class="fields">
    <div class="field">
        <label for="meal_type"> Meal Type: </label>
        <select id="meal_type" name="meal_type" required>
            <option value="" disabled selected> Choose one </option>
            <?php foreach (Meal::TYPES as $type): ?>
                <option value="<?= $type ?>"> <?= $type ?> </option>
            <?php endforeach; ?>
        </select>
        <span class="error" data-error="meal_type"></span>
    </div>
    <div class="field">
        <label for="food_name"> Food Item: </label>
        <input type="text" id="food_name" name="food_name" maxlength="100" placeholder="e.g. Grilled chicken" required>
        <span class="error" data-error="food_name"></span>
    </div>
    <div class="field">
        <label for="calories"> Calories (kcal): </label>
        <input type="number" id="calories" name="calories" min="0" max="5000" placeholder="e.g. 330" required>
        <span class="error" data-error="calories"></span>
    </div>
    <?php if ($withDate ?? true): ?>
    <div class="field">
        <label for="eaten_on"> Date: </label>
        <input type="date" id="eaten_on" name="eaten_on" max="<?= today() ?>" value="<?= today() ?>" required>
        <span class="error" data-error="eaten_on"></span>
    </div>
    <?php endif; ?>
</div>
