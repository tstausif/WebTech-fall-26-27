<form id="filterForm">
    <fieldset>
        <legend> Choose a Day </legend>
        <input type="date" id="filterDate" aria-label="Day" max="<?= today() ?>" value="<?= today() ?>">
        <input type="submit" value="Show Day">
        <input type="button" id="showAll" value="Show All Days">
    </fieldset>
</form>

<form id="deleteForm">
    <fieldset>
        <legend> Your Food Log </legend>
        <table class="list">
            <thead>
                <tr> <th> Select </th> <th> Meal Type </th> <th> Food </th> <th> Calories </th> <th> Date </th> <th> Change </th> </tr>
            </thead>
            <tbody id="mealRows"></tbody>
        </table>
        <span class="error" data-error="ids"></span>
        <p> Total logged calories: <b id="mealTotal"></b> </p>
        <progress id="mealBar" aria-label="Calories eaten out of your daily target" hidden></progress>
    </fieldset>
    <p class="message" role="status"></p>
    <input type="submit" class="danger" value="Delete Selected">
    <input type="reset" value="Clear Ticks">
</form>

<form id="editForm" hidden>
    <fieldset>
        <legend> Edit Meal </legend>
        <input type="hidden" name="id">
        <?php require __DIR__ . '/_meal-fields.php'; ?>
    </fieldset>
    <p class="message" role="status"></p>
    <input type="submit" value="Save Changes">
    <input type="button" id="cancelEdit" value="Cancel">
</form>
