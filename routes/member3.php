<?php
// Member 3 : Meal, Meal History, Calorie Calculator, Water Tracker, Meal Ideas
return [
    // menu group => [page => label]
    'menu' => [
        'Nutrition' => [
            'meal' => 'Meals', 'meal-history' => 'Meal History', 'calorie' => 'Calorie Calculator',
            'water-tracker' => 'Water Tracker', 'meal-ideas' => 'Manage Meal Ideas',
        ],
    ],

    // page => [controller, method, who may open it]
    'pages' => [
        'meal'          => ['NutritionController', 'mealPage', 'user'],
        'meal-history'  => ['NutritionController', 'historyPage', 'user'],
        'calorie'       => ['NutritionController', 'caloriePage', 'user'],
        'water-tracker' => ['NutritionController', 'waterPage', 'user'],
        'meal-ideas'    => ['NutritionController', 'ideasPage', 'Nutritionist'],
    ],

    // action => [HTTP method, controller, method, who may call it]
    'api' => [
        'meal_ideas'        => ['GET', 'NutritionController', 'mealIdeas', 'user'],
        'idea_save'         => ['POST', 'NutritionController', 'saveIdea', 'Nutritionist'],
        'idea_delete'       => ['POST', 'NutritionController', 'deleteIdeas', 'Nutritionist'],
        'meal_add'          => ['POST', 'NutritionController', 'addMeal', 'user'],
        'meal_list'         => ['GET', 'NutritionController', 'listMeals', 'user'],
        'meal_update'       => ['POST', 'NutritionController', 'updateMeal', 'user'],
        'meal_delete'       => ['POST', 'NutritionController', 'deleteMeals', 'user'],
        'calorie_calculate' => ['POST', 'NutritionController', 'calculateCalories', 'user'],
        'water_save'        => ['POST', 'NutritionController', 'saveWater', 'user'],
        'water_today'       => ['GET', 'NutritionController', 'waterToday', 'user'],
    ],
];
