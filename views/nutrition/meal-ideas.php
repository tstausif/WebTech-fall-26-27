<p> Everyone sees these ideas on the Meals page. </p>

<div class="split">
    <form id="ideaForm">
        <fieldset>
            <legend id="ideaTitle"> Add a Meal Idea </legend>
            <input type="hidden" name="id">
            <?php $withDate = false; require __DIR__ . '/_meal-fields.php'; ?>
        </fieldset>
        <p class="message" role="status"></p>
        <input type="submit" value="Save Idea">
        <input type="reset" value="Clear">
    </form>

    <form id="deleteForm">
        <fieldset>
            <legend> All Meal Ideas </legend>
            <table class="list">
                <thead>
                    <tr> <th> Select </th> <th> Meal Type </th> <th> Food </th> <th> Calories </th> <th> Change </th> </tr>
                </thead>
                <tbody id="ideaRows"></tbody>
            </table>
            <span class="error" data-error="ids"></span>
        </fieldset>
        <p class="message" role="status"></p>
        <input type="submit" class="danger" value="Delete Selected">
        <input type="reset" value="Clear Ticks">
    </form>
</div>
