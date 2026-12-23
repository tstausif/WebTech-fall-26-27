<div class="split">
    <form id="scheduleForm">
        <fieldset>
            <legend> Plan a Workout </legend>
            <div class="fields">
                <div class="field" role="group" aria-label="Day">
                    <span class="label"> Day: </span>
                    <?php foreach (Schedule::DAYS as $day): ?>
                        <label> <input type="checkbox" name="days[]" value="<?= $day ?>"> <?= $day ?> </label>
                    <?php endforeach; ?>
                    <span class="error" data-error="days"></span>
                </div>
                <div class="field">
                    <label for="workout"> Workout: </label>
                    <select id="workout" name="workout" required>
                        <option value="" disabled selected> Choose one </option>
                        <?php foreach ([...array_keys(Workout::CATALOG), 'Rest Day'] as $name): ?>
                            <option value="<?= $name ?>"> <?= $name ?> </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error" data-error="workout"></span>
                </div>
                <div class="field">
                    <label for="start_time"> Time: </label>
                    <input type="time" id="start_time" name="start_time" required>
                    <span class="error" data-error="start_time"></span>
                </div>
            </div>
        </fieldset>
        <p class="message" role="status"></p>
        <input type="submit" value="Add to Schedule">
        <input type="reset">
    </form>

    <form id="deleteForm">
        <fieldset>
            <legend> Your Week </legend>
            <table class="list">
                <thead> <tr> <th> Select </th> <th> Day </th> <th> Time </th> <th> Workout </th> </tr> </thead>
                <tbody id="scheduleRows"></tbody>
            </table>
            <span class="error" data-error="ids"></span>
        </fieldset>
        <p class="message" role="status"></p>
        <input type="submit" class="danger" value="Remove Selected">
        <input type="reset" value="Clear Ticks">
    </form>
</div>
