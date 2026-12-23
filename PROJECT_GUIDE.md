# SmartFit project guide

SmartFit is a fitness and meal planner built with plain PHP, MySQL and AJAX in the MVC pattern. There is no framework. To install and run it, see [README.md](README.md). To push and merge your work, see [GIT_GUIDE.md](GIT_GUIDE.md).

## Who owns what

Fill in the names once.

| Member | Name | GitHub username | Part |
|---|---|---|---|
| 1 | | | Accounts: login, sign up, forgot password, profile |
| 2 | | | Workouts: workout, goals, schedule, workout history |
| 3 | | | Nutrition: meals, meal history, calorie calculator, water tracker, meal ideas |
| 4 | | | Site: home, progress, contact, feedback, admin |

Each member changes only the files in their own column.

| | Member 1 | Member 2 | Member 3 | Member 4 |
|---|---|---|---|---|
| Routes and menu | `routes/member1.php` | `routes/member2.php` | `routes/member3.php` | `routes/member4.php` |
| Controllers | `AuthController` | `WorkoutController` | `NutritionController` | `SiteController`, `ProgressController`, `AdminController` |
| Models | `User` | `Workout`, `Schedule` | `Meal`, `MealIdea`, `CalorieResult`, `WaterLog` | `Message` |
| Views | `views/auth/` | `views/workout/` | `views/nutrition/` | `views/site/`, `views/progress/`, `views/admin/` |
| JavaScript | `auth.js` | `workout.js` | `nutrition.js` | `site.js` |
| CSS | `auth.css` | `workout.css` | `nutrition.css` | `site.css` |
| Database tables | `users`, `user_goals` | `workout_logs`, `schedules` | `meal_ideas`, `meals`, `calorie_results`, `water_logs` | `weight_logs`, `contacts`, `feedback` |

### Shared files

Everyone uses these. **Tell the group before you change one**, and change it in a small pull request of its own.

- `index.php`, `api.php`, `core/`, `config/`
- `views/layout/`, `views/shared/`
- `public/css/style.css`, `public/js/app.js`, `public/images/`
- `models/Goal.php` (Members 1 and 2), `models/WeightLog.php` (Members 1, 3 and 4)
- `database/smartfit.sql` and `tests/`: edit only your own section, and you do not need to ask

## How a request works

**A page**, for example `index.php?page=meal`:

1. `index.php` finds `meal` in `routes/member3.php` and checks that the user may open it.
2. It runs `mealPage()` in `NutritionController`.
3. `render()` shows `views/nutrition/meal.php` inside the shared layout, and loads `nutrition.css` and `nutrition.js`.

**An AJAX call**, for example saving a meal:

1. `bindForm()` in `app.js` sends the form to `api.php?action=meal_add`.
2. `api.php` finds `meal_add` in `routes/member3.php` and runs `addMeal()` in `NutritionController`.
3. The controller checks the input with `Validator`. The `Meal` model runs the SQL.
4. The answer is JSON: `{"success": true, "data": ...}` or `{"success": false, "errors": {"field": "message"}}`. Each error appears beside the field with that name.

## How to add a page

This example adds a "Recipes" page for Member 3. No shared file changes.

1. In `routes/member3.php`, add one line to `menu` and one to `pages`:
   ```php
   'recipes' => 'Recipes',                                      // in 'menu'
   'recipes' => ['NutritionController', 'recipesPage', 'user'], // in 'pages'
   ```
   The last value says who may open the page: `all`, `user` (anyone logged in), or one role such as `Admin`.
2. In `NutritionController.php`, add the method:
   ```php
   public function recipesPage(): void
   {
       render('nutrition/recipes', ['title' => 'Recipes', 'script' => 'nutrition.js', 'init' => 'initRecipesPage']);
   }
   ```
3. Create `views/nutrition/recipes.php` with the HTML. The layout already adds the menu and the `<h1>`.
4. In `nutrition.js`, add `function initRecipesPage() { ... }`.

Page and action names must be different in the whole project. Before you add one, search `routes/` for it.

## Code rules

- SQL only in `models/`, always through `query()` with `?` for each value. Never put a variable inside the SQL text.
- Print user text with `e()` in PHP and `textContent` in JavaScript, so nobody can inject HTML.
- Check every input in the controller with `Validator`, even when the browser checks it too.
- Every query on personal data must have `user_id = ?`.
- Passwords and other settings of your own computer go in `config/local.php`, never in Git.

## Design rules

The look comes from the logo: turquoise, navy, and weight plates. Before you write new CSS, use what `style.css` already has.

| For | Use |
|---|---|
| A form | `<form>`, `<fieldset>`, `<legend>`, then `<div class="fields">` with one `<div class="field">` for each input |
| Radio buttons or tick boxes | `<div class="field" role="group" aria-label="Rating">` |
| A table with data | `<table class="list">` |
| A name with its value | `<dl class="facts">` |
| A form beside a list | `<div class="split">` around both |
| The main button | `input type="submit"`. One for each form. |
| A delete button | add `class="danger"` |
| A link that looks like a button | `class="button"`, or `class="button quiet"` for the second choice |

- Use the colour names, such as `var(--navy)`, not new colour codes.
- Blue, red and yellow plates mean cardio, strength and flexibility. Do not use them as decoration.
- New CSS for your pages goes in your own CSS file. Start the selector with an id or class from your page.
- Check every page at phone width too: press F12, then Ctrl+Shift+M.

## Before you open a pull request

- [ ] Your page works, and wrong input shows a clear message
- [ ] The page also works at phone width
- [ ] `node tests/api_test.mjs` passes (it needs all four parts in the project)
- [ ] `git status` lists only your own files
