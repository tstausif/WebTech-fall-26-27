<p> This is a rough estimate (35 ml per kg of body weight, 1 glass = 250 ml). </p>

<div class="split">
    <form id="waterForm">
        <fieldset>
            <legend> Your Water Intake </legend>
            <div class="fields">
                <?php require __DIR__ . '/../shared/_weight-field.php'; ?>
                <div class="field">
                    <label for="glasses"> Total glasses drunk today: </label>
                    <input type="number" id="glasses" name="glasses" min="0" max="30" placeholder="e.g. 5" required>
                    <span class="error" data-error="glasses"></span>
                </div>
            </div>
        </fieldset>
        <p class="message" role="status"></p>
        <input type="submit" value="Save Water Intake">
        <input type="reset">
    </form>

    <fieldset>
        <legend> Today </legend>
        <div id="glassRow" class="glasses" aria-hidden="true"></div>
        <p id="waterResult" class="result"> Nothing saved for today yet. </p>
    </fieldset>
</div>
