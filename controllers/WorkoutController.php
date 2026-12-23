<?php
// Member 2 : Workout, Fitness Goals, Schedule, Workout History
class WorkoutController
{
    // ----- pages -----

    public function workoutPage(): void
    {
        render('workout/workout', ['title' => 'Workout Plans', 'script' => 'workout.js', 'init' => 'initWorkoutPage']);
    }

    public function goalPage(): void
    {
        render('workout/goal', [
            'title' => 'Fitness Goals',
            'script' => 'workout.js',
            'init' => 'initGoalPage',
            'goals' => Goal::forUser(user_id()),
        ]);
    }

    public function schedulePage(): void
    {
        render('workout/schedule', ['title' => 'Workout Schedule', 'script' => 'workout.js', 'init' => 'initSchedulePage']);
    }

    public function historyPage(): void
    {
        render('workout/workout-history', ['title' => 'Workout History', 'script' => 'workout.js', 'init' => 'initWorkoutHistoryPage']);
    }

    // ----- AJAX -----

    public function addWorkouts(): array
    {
        $input = new Validator($_POST);
        $workouts = $input->choices('workouts', 'workout', array_keys(Workout::CATALOG));
        $minutes = $input->int('minutes', 'Minutes', 1, 600);
        $date = $input->pastDate('logged_on', 'Date');
        $input->check();
        Workout::addMany(user_id(), $workouts, $minutes, $date);
        return ['saved' => count($workouts)];
    }

    public function listWorkouts(): array
    {
        return Workout::forUser(user_id());
    }

    public function deleteWorkouts(): array
    {
        $input = new Validator($_POST);
        $ids = $input->ids();
        $input->check();
        return ['deleted' => Workout::delete(user_id(), $ids)];
    }

    public function saveGoal(): array
    {
        $input = new Validator($_POST);
        $goals = $input->choices('goals', 'goal', Goal::OPTIONS);
        $target = $input->int('weekly_target', 'Workouts per week', 1, 14);
        $input->check();
        transaction(function () use ($goals, $target) {
            Goal::replace(user_id(), $goals);
            User::setWeeklyTarget(user_id(), $target);
        });
        return [];
    }

    public function addSchedule(): array
    {
        $input = new Validator($_POST);
        $days = $input->choices('days', 'day', Schedule::DAYS);
        $workout = $input->choice('workout', 'a workout', [...array_keys(Workout::CATALOG), 'Rest Day']);
        $time = $input->raw('start_time');
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/D', $time)) {
            $input->fail('start_time', 'Please select a time');
        }
        $input->check();
        Schedule::addMany(user_id(), $days, $workout, $time);
        return ['saved' => count($days)];
    }

    public function listSchedule(): array
    {
        return Schedule::forUser(user_id());
    }

    public function deleteSchedule(): array
    {
        $input = new Validator($_POST);
        $ids = $input->ids();
        $input->check();
        return ['deleted' => Schedule::delete(user_id(), $ids)];
    }
}
