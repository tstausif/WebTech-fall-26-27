<form id="profileForm">
    <fieldset>
        <legend> Personal Information </legend>
        <div class="fields">
            <div class="field">
                <label for="full_name"> Full Name: </label>
                <input type="text" id="full_name" name="full_name" maxlength="100" value="<?= e($user['full_name']) ?>" required>
                <span class="error" data-error="full_name"></span>
            </div>
            <div class="field" role="group" aria-label="Email">
                <span class="label"> Email: </span>
                <span class="value"> <?= e($user['email']) ?> </span>
            </div>
            <div class="field" role="group" aria-label="Account Type">
                <span class="label"> Account Type: </span>
                <span class="value"> <?= e($user['role']) ?> </span>
            </div>
            <div class="field">
                <label for="age"> Age: </label>
                <input type="number" id="age" name="age" min="1" max="120" value="<?= e($user['age']) ?>" placeholder="e.g. 22" required>
                <span class="error" data-error="age"></span>
            </div>
            <div class="field" role="group" aria-label="Gender">
                <span class="label"> Gender: </span>
                <?php foreach (['Male', 'Female'] as $gender): ?>
                    <label> <input type="radio" name="gender" value="<?= $gender ?>" <?= $user['gender'] === $gender ? 'checked' : '' ?> required> <?= $gender ?> </label>
                <?php endforeach; ?>
                <span class="error" data-error="gender"></span>
            </div>
        </div>
    </fieldset>
    <fieldset>
        <legend> Fitness Information </legend>
        <div class="fields">
            <?php require __DIR__ . '/../shared/_height-field.php'; ?>
            <?php require __DIR__ . '/../shared/_weight-field.php'; ?>
            <div class="field" role="group" aria-label="Main Goal">
                <span class="label"> Main Goal: </span>
                <?php require __DIR__ . '/../shared/_goal-boxes.php'; ?>
            </div>
        </div>
    </fieldset>
    <p class="message" role="status"></p>
    <input type="submit" value="Save Profile">
    <input type="reset">
</form>
