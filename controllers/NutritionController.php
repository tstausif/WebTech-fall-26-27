<?php
// Member 3 : Meal, Meal History, Meal Ideas, Calorie Calculator, Water Tracker
class NutritionController
{
    // ----- pages -----

    public function mealPage(): void
    {
        render('nutrition/meal', ['title' => 'Daily Meal Planner', 'script' => 'nutrition.js', 'init' => 'initMealPage']);
    }

    public function historyPage(): void
    {
        render('nutrition/meal-history', ['title' => 'Meal History', 'script' => 'nutrition.js', 'init' => 'initMealHistoryPage']);
    }

    public function caloriePage(): void
    {
        render('nutrition/calorie', [
            'title' => 'Daily Calorie Estimate',
            'script' => 'nutrition.js',
            'init' => 'initCaloriePage',
            'weight' => WeightLog::latest(user_id()),
            'target' => CalorieResult::target(user_id()),
        ]);
    }

    public function waterPage(): void
    {
        render('nutrition/water-tracker', [
            'title' => 'Daily Water Tracker',
            'script' => 'nutrition.js',
            'init' => 'initWaterPage',
            'weight' => WeightLog::latest(user_id()),
        ]);
    }

    public function ideasPage(): void
    {
        render('nutrition/meal-ideas', ['title' => 'Manage Meal Ideas', 'script' => 'nutrition.js', 'init' => 'initMealIdeasPage']);
    }

    // ----- AJAX: meal ideas -----

    public function mealIdeas(): array
    {
        return MealIdea::all();
    }

    /** Adds an idea, or changes the one whose id is sent. */
    public function saveIdea(): array
    {
        $input = new Validator($_POST);
        $isNew = $input->raw('id') === '';
        $id = $isNew ? 0 : $input->int('id', 'Idea id', 1, 999999999);
        $idea = $this->readFood($input);
        $input->check();
        if ($isNew) {
            MealIdea::create($idea);
        } elseif (!MealIdea::update($id, $idea)) {
            throw new ValidationError(['form' => 'This meal idea was not found']);
        }
        return $idea;
    }

    public function deleteIdeas(): array
    {
        $input = new Validator($_POST);
        $ids = $input->ids();
        $input->check();
        return ['deleted' => MealIdea::delete($ids)];
    }

    // ----- AJAX: meals -----

    public function addMeal(): array
    {
        $input = new Validator($_POST);
        $meal = $this->readMeal($input);
        $input->check();
        return ['id' => Meal::create(user_id(), $meal)] + $meal;
    }

    public function listMeals(): array
    {
        $date = null;
        if (($_GET['date'] ?? '') !== '') {
            $input = new Validator($_GET);
            $date = $input->pastDate('date', 'Date');
            $input->check();
        }
        $meals = Meal::forUser(user_id(), $date);
        return [
            'meals' => $meals,
            'total' => array_sum(array_column($meals, 'calories')),
            'target' => CalorieResult::target(user_id()),
        ];
    }

    public function updateMeal(): array
    {
        $input = new Validator($_POST);
        $id = $input->int('id', 'Meal id', 1, 999999999);
        $meal = $this->readMeal($input);
        $input->check();
        if (!Meal::update(user_id(), $id, $meal)) {
            throw new ValidationError(['form' => 'This meal was not found']);
        }
        return ['id' => $id] + $meal;
    }

    public function deleteMeals(): array
    {
        $input = new Validator($_POST);
        $ids = $input->ids();
        $input->check();
        return ['deleted' => Meal::delete(user_id(), $ids)];
    }

    private function readMeal(Validator $input): array
    {
        return $this->readFood($input) + ['eaten_on' => $input->pastDate('eaten_on', 'Date')];
    }

    private function readFood(Validator $input): array
    {
        return [
            'meal_type' => $input->choice('meal_type', 'a meal type', Meal::TYPES),
            'food_name' => $input->text('food_name', 'Food item', 2, 100),
            'calories' => $input->int('calories', 'Calories', 0, 5000),
        ];
    }

    // ----- AJAX: calorie calculator -----

    public function calculateCalories(): array
    {
        $input = new Validator($_POST);
        $age = $input->int('age', 'Age', 18, 100);
        $sex = $input->choice('sex', 'Male or Female', ['Male', 'Female']);
        $weight = $input->weight();
        $height = $input->height();
        $activity = $input->choice('activity', 'an activity level', array_keys(CalorieResult::ACTIVITY));
        $input->check();

        $estimate = CalorieResult::estimate($age, $sex, $weight, $height, (float) $activity);
        CalorieResult::create(user_id(), $age, $sex, $weight, $height, $activity, $estimate);
        return ['estimate' => $estimate];
    }

    // ----- AJAX: water tracker -----

    public function saveWater(): array
    {
        $input = new Validator($_POST);
        $weight = $input->weight();
        $glasses = $input->int('glasses', 'Glasses', 0, 30);
        $input->check();
        $date = today();
        WaterLog::save(user_id(), $date, $weight, $glasses);
        return WaterLog::forDay(user_id(), $date);
    }

    public function waterToday(): ?array
    {
        return WaterLog::forDay(user_id(), today());
    }
}
