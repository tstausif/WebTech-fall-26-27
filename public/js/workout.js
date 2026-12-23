// Member 2 : Workout, Fitness Goals, Schedule, Workout History

function initWorkoutPage() {
    bindForm(byId("workoutForm"), "workout_add", {
        check: needOneTick("workouts", "Select at least one workout"),
        done({ saved }, form) {
            form.reset();
            showMessage(form, `${saved} workout(s) saved.`);
        }
    });
}

function initGoalPage() {
    bindForm(byId("goalForm"), "goal_save", {
        check: needOneTick("goals", "Select at least one goal"),
        done(data, form) {
            showMessage(form, "Goal saved.");
        }
    });
}

function initSchedulePage() {
    const deleteForm = byId("deleteForm");

    async function load() {
        try {
            fillTable(byId("scheduleRows"), await apiGet("schedule_list"), row => [
                tickBox(row.id), row.day, row.start_time, row.workout
            ], "Nothing planned yet.");
        } catch (error) {
            showErrors(deleteForm, { form: error.message });
        }
    }

    bindForm(byId("scheduleForm"), "schedule_add", {
        check: needOneTick("days", "Select at least one day"),
        async done(data, form) {
            form.reset();
            showMessage(form, "Added to your schedule.");
            await load();
        }
    });
    bindDeleteForm(deleteForm, "schedule_delete", load);
    load();
}

function initWorkoutHistoryPage() {
    const deleteForm = byId("deleteForm");

    async function load() {
        try {
            fillTable(byId("workoutRows"), await apiGet("workout_list"), row => [
                tickBox(row.id), row.workout, `${row.minutes} minutes`, showDate(row.logged_on)
            ], "No workouts yet.");
        } catch (error) {
            showErrors(deleteForm, { form: error.message });
        }
    }

    bindDeleteForm(deleteForm, "workout_delete", load);
    load();
}
