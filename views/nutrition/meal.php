<div class="split">
    <form id="mealForm">
        <fieldset>
            <legend> Log a Meal </legend>
            <?php require __DIR__ . '/_meal-fields.php'; ?>
        </fieldset>
        <p class="message" role="status"></p>
        <input type="submit" value="Save Meal">
        <input type="reset">
    </form>

    <fieldset>
        <legend> Example Meal Ideas </legend>
        <p> Click "Use" to fill the form. Calories are approximate. </p>
        <table class="list">
            <tbody id="mealIdeas"></tbody>
        </table>
    </fieldset>
</div>
<p> <a href="index.php?page=meal-history"> See your meal history </a> </p>
