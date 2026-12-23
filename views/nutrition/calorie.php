<p> This is a rough educational estimate, not medical advice. </p>

<div class="split">
    <form id="calorieForm">
        <fieldset>
            <legend> Your Information </legend>
            <div class="fields">
                <div class="field">
                    <label for="age"> Age: </label>
                    <input type="number" id="age" name="age" min="18" max="100" value="<?= e($user['age']) ?>" placeholder="Age in years" required>
                    <span class="error" data-error="age"></span>
                </div>
                <div class="field" role="group" aria-label="Sex used for formula">
                    <span class="label"> Sex used for formula: </span>
                    <?php foreach (['Male', 'Female'] as $sex): ?>
                        <label> <input type="radio" name="sex" value="<?= $sex ?>" <?= $user['gender'] === $sex ? 'checked' : '' ?> required> <?= $sex ?> </label>
                    <?php endforeach; ?>
                    <span class="error" data-error="sex"></span>
                </div>
                <?php require __DIR__ . '/../shared/_weight-field.php'; ?>
                <?php require __DIR__ . '/../shared/_height-field.php'; ?>
                <div class="field">
                    <label for="activity"> Activity Level: </label>
                    <select id="activity" name="activity" required>
                        <option value="" disabled selected> Choose one </option>
                        <?php foreach (CalorieResult::ACTIVITY as $value => $label): ?>
                            <option value="<?= $value ?>"> <?= $label ?> </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error" data-error="activity"></span>
                </div>
            </div>
        </fieldset>
        <p class="message" role="status"></p>
        <input type="submit" value="Calculate Estimate">
        <input type="reset">
    </form>

    <fieldset>
        <legend> Result </legend>
        <p id="calorieResult" class="result">
            <?= $target === null ? 'Your estimate will appear here.' : 'Your saved daily target: about ' . $target . ' kcal/day.' ?>
        </p>
    </fieldset>
</div>
