// Member 3 : Meal, Meal History, Calorie Calculator, Water Tracker, Meal Ideas

// The browser checks required fields and number limits. This catches "   " as a food name.
function checkMeal(form) {
    return form.food_name.value.trim().length < 2 ? { food_name: "Enter the food item" } : {};
}

function smallButton(text, onClick) {
    const button = document.createElement("input");
    button.type = "button";
    button.className = "small";
    button.value = text;
    button.addEventListener("click", onClick);
    return button;
}

async function initMealPage() {
    const form = byId("mealForm");
    bindForm(form, "meal_add", {
        check: checkMeal,
        done(meal) {
            form.reset();
            showMessage(form, `Saved: ${meal.food_name}, ${meal.calories} kcal on ${showDate(meal.eaten_on)}.`);
        }
    });

    try {
        fillTable(byId("mealIdeas"), await apiGet("meal_ideas"), idea => [
            idea.meal_type,
            idea.food_name,
            `${idea.calories} kcal`,
            smallButton("Use", () => {
                form.meal_type.value = idea.meal_type;
                form.food_name.value = idea.food_name;
                form.calories.value = idea.calories;
                form.scrollIntoView();
            })
        ]);
    } catch (error) {
        showErrors(form, { form: error.message });
    }
}

function initMealHistoryPage() {
    const deleteForm = byId("deleteForm");
    const editForm = byId("editForm");
    const day = byId("filterDate");

    async function load() {
        try {
            const { meals, total, target } = await apiGet("meal_list", { date: day.value });
            fillTable(byId("mealRows"), meals, meal => [
                tickBox(meal.id),
                meal.meal_type,
                meal.food_name,
                `${meal.calories} kcal`,
                showDate(meal.eaten_on),
                smallButton("Edit", () => startEdit(meal))
            ], "No meals found.");
            // The target is for one day, so it is only shown when one day is chosen.
            byId("mealTotal").textContent = day.value && target ? `${total} of ${target} kcal` : `${total} kcal`;
            byId("mealBar").hidden = !(day.value && target);
            byId("mealBar").max = target ?? 1;
            byId("mealBar").value = total;
        } catch (error) {
            showErrors(deleteForm, { form: error.message });
        }
    }

    function startEdit(meal) {
        clearMessages(editForm);
        for (const field of ["id", "meal_type", "food_name", "calories", "eaten_on"]) {
            editForm.elements[field].value = meal[field];
        }
        editForm.hidden = false;
        editForm.scrollIntoView();
    }

    byId("filterForm").addEventListener("submit", event => {
        event.preventDefault();
        clearMessages(deleteForm);
        load();
    });
    byId("showAll").addEventListener("click", () => {
        day.value = "";
        clearMessages(deleteForm);
        load();
    });
    byId("cancelEdit").addEventListener("click", () => editForm.hidden = true);

    bindForm(deleteForm, "meal_delete", {
        check: needOneTick("ids", "Select at least one meal"),
        async done({ deleted }) {
            editForm.hidden = true; // the meal being edited may be gone
            showMessage(deleteForm, `${deleted} meal(s) deleted.`);
            await load();
        }
    });
    bindForm(editForm, "meal_update", {
        check: checkMeal,
        async done() {
            editForm.hidden = true;
            clearMessages(deleteForm);
            showMessage(deleteForm, "Meal updated.");
            await load();
        }
    });

    load();
}

function initCaloriePage() {
    bindForm(byId("calorieForm"), "calorie_calculate", {
        done({ estimate }) {
            byId("calorieResult").textContent =
                `Estimated maintenance calories: about ${estimate} kcal/day. Individual needs can vary. Saved as your daily target.`;
        }
    });
}

async function initWaterPage() {
    const form = byId("waterForm");

    // One drawing per glass: the day's need, or more when the user drank more.
    function drawGlasses(day) {
        const count = Math.max(day.glasses, Math.ceil(day.need / 250));
        byId("glassRow").replaceChildren(...Array.from({ length: count }, (_, i) => {
            const glass = document.createElement("span");
            glass.className = i < day.glasses ? "glass full" : "glass";
            return glass;
        }));
    }

    function show(day) {
        drawGlasses(day);
        byId("waterResult").textContent =
            `Daily need: ${day.need} ml. Drunk: ${day.drunk} ml. ` +
            (day.remaining > 0 ? `Remaining: ${day.remaining} ml.` : "Goal reached!");
    }

    bindForm(form, "water_save", {
        done(day) {
            show(day);
            showMessage(form, "Saved for today.");
        }
    });

    try {
        const day = await apiGet("water_today");
        if (day) {
            form.weight.value = day.weight;
            form.glasses.value = day.glasses;
            show(day);
        }
    } catch (error) {
        showErrors(form, { form: error.message });
    }
}

// For nutritionists. One form adds an idea (empty id) or edits one (id filled in).
function initMealIdeasPage() {
    const form = byId("ideaForm");
    const deleteForm = byId("deleteForm");

    async function load() {
        try {
            fillTable(byId("ideaRows"), await apiGet("meal_ideas"), idea => [
                tickBox(idea.id),
                idea.meal_type,
                idea.food_name,
                `${idea.calories} kcal`,
                smallButton("Edit", () => startEdit(idea))
            ], "No meal ideas yet.");
        } catch (error) {
            showErrors(deleteForm, { form: error.message });
        }
    }

    function startEdit(idea) {
        clearMessages(form);
        for (const field of ["id", "meal_type", "food_name", "calories"]) {
            form.elements[field].value = idea[field];
        }
        byId("ideaTitle").textContent = "Edit Meal Idea";
        form.scrollIntoView();
    }

    // A form reset does not clear hidden fields, so go back to "add" by hand.
    form.addEventListener("reset", () => {
        form.elements.id.value = "";
        byId("ideaTitle").textContent = "Add a Meal Idea";
    });

    bindForm(form, "idea_save", {
        check: checkMeal,
        async done(idea) {
            form.reset();
            showMessage(form, `Saved: ${idea.food_name}.`);
            await load();
        }
    });
    bindDeleteForm(deleteForm, "idea_delete", async () => {
        form.reset(); // the idea being edited may be gone
        await load();
    });
    load();
}
