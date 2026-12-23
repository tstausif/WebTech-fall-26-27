<form id="workoutForm">
    <fieldset>
        <legend> Choose Your Workouts </legend>
        <div class="catalog">
            <?php foreach (Workout::CATALOG as $name => [$time, $kind]): ?>
                <label>
                    <input type="checkbox" name="workouts[]" value="<?= $name ?>">
                    <i class="plate <?= Workout::kind($name) ?>"></i>
                    <b> <?= $name ?> </b>
                    <span> <?= $kind ?> </span>
                    <span> <?= $time ?> </span>
                </label>
            <?php endforeach; ?>
        </div>
        <span class="error" data-error="workouts"></span>
        <div class="fields">
            <div class="field">
                <label for="minutes"> Minutes for each: </label>
                <input type="number" id="minutes" name="minutes" min="1" max="600" placeholder="e.g. 20" required>
                <span class="error" data-error="minutes"></span>
            </div>
            <div class="field">
                <label for="logged_on"> Date: </label>
                <input type="date" id="logged_on" name="logged_on" max="<?= today() ?>" value="<?= today() ?>" required>
                <span class="error" data-error="logged_on"></span>
            </div>
        </div>
    </fieldset>
    <p class="message" role="status"></p>
    <input type="submit" value="Mark Complete">
    <input type="reset">
</form>
<p> <a href="index.php?page=workout-history"> See your workout history </a> </p>
