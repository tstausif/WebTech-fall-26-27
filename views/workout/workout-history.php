<form id="deleteForm">
    <fieldset>
        <legend> Completed Workouts </legend>
        <table class="list">
            <thead> <tr> <th> Select </th> <th> Workout </th> <th> Duration </th> <th> Date </th> </tr> </thead>
            <tbody id="workoutRows"></tbody>
        </table>
        <span class="error" data-error="ids"></span>
    </fieldset>
    <p class="message" role="status"></p>
    <input type="submit" class="danger" value="Remove Selected">
    <input type="reset" value="Clear Ticks">
</form>
