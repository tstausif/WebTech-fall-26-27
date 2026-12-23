<form id="goalForm">
    <fieldset>
        <legend> Set Your Goal </legend>
        <div class="fields">
            <div class="field" role="group" aria-label="Your Goal">
                <span class="label"> Your Goal: </span>
                <?php require __DIR__ . '/../shared/_goal-boxes.php'; ?>
            </div>
            <div class="field">
                <label for="weekly_target"> Workouts per week: </label>
                <input type="number" id="weekly_target" name="weekly_target" min="1" max="14" value="<?= $user['weekly_target'] ?>" required>
                <span class="error" data-error="weekly_target"></span>
            </div>
        </div>
    </fieldset>
    <p class="message" role="status"></p>
    <input type="submit" value="Save Goal">
    <input type="reset">
</form>
