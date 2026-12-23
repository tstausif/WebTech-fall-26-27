<form id="signupForm">
    <fieldset>
        <legend> Create Your Account </legend>
        <div class="fields">
            <div class="field">
                <label for="full_name"> Full Name: </label>
                <input type="text" id="full_name" name="full_name" maxlength="100" placeholder="Enter Your Name" required>
                <span class="error" data-error="full_name"></span>
            </div>
            <div class="field">
                <label for="email"> Email: </label>
                <input type="email" id="email" name="email" maxlength="150" placeholder="Enter the Email" required>
                <span class="error" data-error="email"></span>
            </div>
            <div class="field" role="group" aria-label="Gender">
                <span class="label"> Gender: </span>
                <label> <input type="radio" name="gender" value="Male" required> Male </label>
                <label> <input type="radio" name="gender" value="Female" required> Female </label>
                <span class="error" data-error="gender"></span>
            </div>
            <div class="field wide">
                <label for="role"> Account Type: </label>
                <select id="role" name="role" required>
                    <option value="" disabled selected> Choose one </option>
                    <?php foreach (User::SIGNUP_ROLES as $role): ?>
                        <option value="<?= $role ?>"> <?= $role ?> </option>
                    <?php endforeach; ?>
                </select>
                <span class="error" data-error="role"></span>
            </div>
            <?php require __DIR__ . '/_password-fields.php'; ?>
            <div class="field">
                <label for="question"> Security Question: </label>
                <select id="question" name="question" required>
                    <option value="" disabled selected> Choose one </option>
                    <?php foreach (User::QUESTIONS as $question): ?>
                        <option value="<?= $question ?>"> <?= $question ?> </option>
                    <?php endforeach; ?>
                </select>
                <span class="error" data-error="question"></span>
            </div>
            <div class="field">
                <label for="answer"> Your Answer: </label>
                <input type="text" id="answer" name="answer" maxlength="50" placeholder="To reset a lost password" required>
                <span class="error" data-error="answer"></span>
            </div>
        </div>
    </fieldset>
    <p class="message" role="status"></p>
    <input type="submit" value="Create Account">
    <input type="reset">
</form>
<p> Already have an account? <a href="index.php?page=login"> Login </a> </p>
