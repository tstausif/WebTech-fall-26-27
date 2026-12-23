<form id="questionForm">
    <fieldset>
        <legend> Step 1: Find Your Account </legend>
        <label for="email"> Email: </label>
        <input type="email" id="email" name="email" placeholder="Enter your registered Email" required>
        <span class="error" data-error="email"></span>
    </fieldset>
    <p class="message" role="status"></p>
    <input type="submit" value="Next">
</form>

<form id="resetForm" hidden>
    <fieldset>
        <legend> Step 2: Set a New Password </legend>
        <input type="hidden" name="email">
        <div class="fields">
            <div class="field">
                <label for="answer" id="questionText"></label>
                <input type="text" id="answer" name="answer" maxlength="50" placeholder="Your answer" required>
                <span class="error" data-error="answer"></span>
            </div>
            <?php require __DIR__ . '/_password-fields.php'; ?>
        </div>
    </fieldset>
    <p class="message" role="status"></p>
    <input type="submit" value="Reset Password">
</form>
<p> <a href="index.php?page=login"> Back to login </a> </p>
