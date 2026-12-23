// Checks the real API and database. Start Apache and MySQL, then run:  node tests/api_test.mjs
// It makes three temporary users and removes them at the end.
import assert from "node:assert/strict";
import sql from "./db.cjs";

const BASE = process.argv[2] ?? "http://localhost/smartfit/";

class Browser {
    cookies = {};

    async fetch(url, options = {}) {
        const cookie = Object.entries(this.cookies).map(pair => pair.join("=")).join("; ");
        const response = await fetch(BASE + url, { ...options, headers: { cookie }, redirect: "manual" });
        for (const line of response.headers.getSetCookie()) {
            const [name, value] = line.split(";")[0].split("=");
            this.cookies[name] = value;
        }
        return response;
    }

    async call(url, options) {
        const response = await this.fetch(url, options);
        const text = await response.text();
        try {
            return { status: response.status, ...JSON.parse(text) };
        } catch {
            throw new Error(`Not JSON from ${url}: ${text.slice(0, 300)}`);
        }
    }

    get(action, params = {}) {
        return this.call("api.php?" + new URLSearchParams({ action, ...params }));
    }

    post(action, fields = {}) {
        const body = new FormData();
        for (const [name, value] of Object.entries(fields)) {
            for (const one of [value].flat()) body.append(name, one);
        }
        return this.call("api.php?action=" + action, { method: "POST", body });
    }
}

let count = 0;
async function test(name, work) {
    try {
        await work();
        console.log("ok    " + name);
        count++;
    } catch (error) {
        console.log(`FAIL  ${name}\n      ${error.message}`);
        process.exitCode = 1;
    }
}

const now = new Intl.DateTimeFormat("en-CA", { timeZone: "Asia/Dhaka" });
const today = now.format(new Date());
const tomorrow = now.format(new Date(Date.now() + 86400000));
const guest = new Browser(), alice = new Browser(), bob = new Browser(), admin = new Browser(), nina = new Browser();
const stamp = Date.now();
const account = name => ({
    full_name: name, email: `${name}${stamp}@test.com`, gender: "Female", role: "User", password: "secret1", confirm_password: "secret1",
    question: "What is your favourite book?", answer: "Dune"
});
const lunch = { meal_type: "Lunch", food_name: "Rice <b>&</b> dal", calories: 500, eaten_on: today };
const body = { age: 30, sex: "Male", weight: 70, height: 170, activity: "1.2" };

await test("signup and login", async () => {
    for (const [browser, name] of [[alice, "alice"], [bob, "bobby"]]) {
        assert.equal((await browser.post("signup", account(name))).status, 200);
        assert.equal((await browser.post("login", { email: account(name).email, password: "secret1" })).status, 200);
    }
    assert.equal((await admin.post("login", { email: "admin@smartfit.com", password: "admin123" })).status, 200);
});
await test("signup refuses a used email and the Admin role", async () => {
    assert.ok((await guest.post("signup", account("alice"))).errors.email);
    assert.ok((await guest.post("signup", { ...account("carol"), role: "Admin" })).errors.role);
});
await test("guest is refused", async () => {
    assert.equal((await guest.get("meal_list")).status, 401);
    assert.equal((await guest.fetch("index.php?page=meal")).status, 302);
});

await test("a saved meal is in the history, and the total is right", async () => {
    await alice.post("meal_add", lunch);
    await alice.post("meal_add", { ...lunch, meal_type: "Snack", calories: 200 });
    const { data } = await alice.get("meal_list", { date: today });
    assert.equal(data.meals.length, 2);
    assert.equal(data.meals[0].food_name, lunch.food_name);
    assert.equal(data.total, 700);
});
await test("bad meals are refused and not saved", async () => {
    const bad = { meal_type: "Brunch", food_name: "   ", calories: 5001, eaten_on: tomorrow };
    for (const [field, value] of Object.entries(bad)) {
        assert.ok((await alice.post("meal_add", { ...lunch, [field]: value })).errors[field], field);
    }
    assert.ok((await alice.post("meal_add", { ...lunch, calories: -1 })).errors.calories);
    assert.ok((await alice.post("meal_add", { ...lunch, eaten_on: "2026-02-30" })).errors.eaten_on);
    assert.equal((await alice.get("meal_list")).data.meals.length, 2);
});
await test("another user cannot see, edit or delete my meals", async () => {
    const { id } = (await alice.get("meal_list")).data.meals[0];
    assert.equal((await bob.get("meal_list")).data.meals.length, 0);
    assert.equal((await bob.post("meal_update", { ...lunch, id })).status, 422);
    assert.equal((await bob.post("meal_delete", { "ids[]": id })).data.deleted, 0);
    assert.equal((await alice.get("meal_list")).data.meals.length, 2);
});
await test("edit (also with no change) and delete", async () => {
    const { id } = (await alice.get("meal_list")).data.meals[0];
    assert.equal((await alice.post("meal_update", { ...lunch, id })).status, 200);
    assert.equal((await alice.post("meal_update", { ...lunch, id, calories: 600 })).status, 200);
    assert.equal((await alice.get("meal_list")).data.total, 800);
    assert.equal((await alice.post("meal_delete", { "ids[]": id })).data.deleted, 1);
    assert.equal((await alice.get("meal_list")).data.total, 200);
    assert.equal((await alice.post("meal_delete")).status, 422);
});
await test("calorie calculator: formula, limits and saved target", async () => {
    // (10*70 + 6.25*170 - 5*30 + 5) * 1.2 = 1941, and -161 instead of +5 for Female = 1741.8
    assert.equal((await alice.post("calorie_calculate", body)).data.estimate, 1941);
    assert.equal((await alice.post("calorie_calculate", { ...body, sex: "Female" })).data.estimate, 1742);
    assert.equal((await alice.get("meal_list")).data.target, 1742);
    for (const [field, value] of [["weight", 19.9], ["weight", 400.1], ["height", 79], ["age", 17], ["activity", "9"]]) {
        assert.ok((await alice.post("calorie_calculate", { ...body, [field]: value })).errors[field], `${field} ${value}`);
    }
    assert.equal((await alice.post("calorie_calculate", { ...body, weight: 20 })).status, 200);
});
await test("water: saving twice keeps one row, never below zero", async () => {
    assert.equal((await alice.get("water_today")).data, null);
    await alice.post("water_save", { weight: 60, glasses: 3 });
    await alice.post("water_save", { weight: 60, glasses: 5 });
    assert.deepEqual((await alice.get("water_today")).data, { weight: 60, glasses: 5, need: 2100, drunk: 1250, remaining: 850 });
    assert.equal((await alice.post("water_save", { weight: 60, glasses: 30 })).data.remaining, 0);
});
await test("only a nutritionist can manage meal ideas", async () => {
    await nina.post("signup", { ...account("nina"), role: "Nutritionist" });
    await nina.post("login", { email: account("nina").email, password: "secret1" });
    assert.equal((await nina.fetch("index.php?page=meal-ideas")).status, 200);
    assert.equal((await alice.fetch("index.php?page=meal-ideas")).status, 302);

    const idea = { meal_type: "Dinner", food_name: `Idea ${stamp}`, calories: 400 };
    const find = async name => (await alice.get("meal_ideas")).data.find(row => row.food_name === name);
    assert.equal((await guest.post("idea_save", idea)).status, 401);
    assert.equal((await alice.post("idea_save", idea)).status, 403);
    assert.ok((await nina.post("idea_save", { ...idea, calories: 5001 })).errors.calories);
    assert.equal(await find(idea.food_name), undefined);

    assert.equal((await nina.post("idea_save", { ...idea, id: "" })).status, 200);
    const { id } = await find(idea.food_name);
    assert.equal((await nina.post("idea_save", { ...idea, id, calories: 450 })).status, 200);
    assert.equal((await find(idea.food_name)).calories, 450);
    assert.equal((await alice.post("idea_delete", { "ids[]": id })).status, 403);
    assert.equal((await nina.post("idea_delete", { "ids[]": id })).data.deleted, 1);
    assert.equal(await find(idea.food_name), undefined);
    assert.equal((await nina.post("idea_save", { ...idea, id })).status, 422);
});

await test("profile, goals and progress", async () => {
    const profile = { full_name: "Alice", gender: "Female", age: 25, height: 170, weight: 68.5, "goals[]": ["Lose weight", "Build muscle"] };
    assert.equal((await alice.post("profile_save", profile)).status, 200);
    assert.equal((await alice.post("goal_save", { "goals[]": "Stay healthy", weekly_target: 5 })).status, 200);
    const { data } = await alice.post("progress_save", { height: 180, weight: 81 });
    assert.equal(data.bmi, "25.0 (Above typical adult range)");
    assert.equal(data.weights.length, 1);
});
await test("the profile adds a weight only when it changed", async () => {
    const profile = { full_name: "Bobby", gender: "Male", age: 25, height: 170, weight: 70, "goals[]": "Lose weight" };
    sql(`INSERT INTO weight_logs (user_id, weight_kg, logged_on) SELECT id, 70, '2026-01-01' FROM users WHERE email = '${account("bobby").email}'`);
    await bob.post("profile_save", profile);
    assert.equal((await bob.get("progress_get")).data.weights.length, 1);
    await bob.post("profile_save", { ...profile, weight: 70.5 });
    assert.equal((await bob.get("progress_get")).data.weights.length, 2);
});
await test("progress counts this week's workouts against the target", async () => {
    await bob.post("goal_save", { "goals[]": "Lose weight", weekly_target: 3 });
    await bob.post("workout_add", { "workouts[]": "Cycling", minutes: 20, logged_on: today });
    await bob.post("workout_add", { "workouts[]": "Cycling", minutes: 20, logged_on: now.format(new Date(Date.now() - 7 * 86400000)) });
    const { data } = await bob.get("progress_get");
    assert.deepEqual([data.workouts, data.this_week, data.weekly_target], [2, 1, 3]);
});
await test("workouts and schedule", async () => {
    await alice.post("workout_add", { "workouts[]": ["Cycling", "Stretching"], minutes: 20, logged_on: today });
    const { data } = await alice.get("workout_list");
    assert.equal(data.length, 2);
    assert.equal((await bob.post("workout_delete", { "ids[]": data[0].id })).data.deleted, 0);
    assert.equal((await alice.post("workout_delete", { "ids[]": data.map(row => row.id) })).data.deleted, 2);

    const plan = { "days[]": ["Sunday", "Monday"], workout: "Cycling", start_time: "07:30" };
    await alice.post("schedule_add", plan);
    await alice.post("schedule_add", plan);
    const week = (await alice.get("schedule_list")).data;
    assert.deepEqual(week.map(row => `${row.day} ${row.start_time}`), ["Monday 07:30", "Sunday 07:30"]);
    assert.equal((await alice.post("schedule_delete", { "ids[]": week[0].id })).data.deleted, 1);
});
await test("contact and feedback reach the admin, and refuse bad input", async () => {
    const sender = { full_name: "Api Test", email: `sender${stamp}@test.com` };
    assert.equal((await guest.post("contact_send", { ...sender, message: "Hello" })).status, 200);
    assert.equal((await guest.post("feedback_send", { ...sender, rating: 4, comment: "Very useful app" })).status, 200);
    const { contacts, feedback } = (await admin.get("admin_overview")).data;
    sql(`DELETE FROM contacts WHERE email = '${sender.email}'; DELETE FROM feedback WHERE email = '${sender.email}'`);
    assert.equal(contacts.find(row => row.email === sender.email)?.message, "Hello");
    assert.equal(feedback.find(row => row.email === sender.email)?.rating, 4);

    const broken = await guest.call("api.php?action=contact_send", {
        method: "POST", body: new Blob([`full_name=Api%FFTest&email=${sender.email}&message=Hello`], { type: "application/x-www-form-urlencoded" })
    });
    assert.ok(broken.errors.full_name);
    assert.ok((await guest.post("contact_send")).errors.message);
    assert.ok((await guest.post("feedback_send", { rating: 6 })).errors.rating);
});
await test("forgot password needs the right answer, and ends open logins", async () => {
    const reset = { email: account("alice").email, answer: "wrong", password: "secret2", confirm_password: "secret2" };
    assert.equal((await guest.post("forgot_question", { email: reset.email })).data.question, "What is your favourite book?");
    assert.ok((await guest.post("forgot_reset", reset)).errors.answer);
    assert.equal((await guest.post("forgot_reset", { ...reset, answer: " dune " })).status, 200);
    assert.equal((await guest.post("login", { email: reset.email, password: "secret1" })).status, 422);
    assert.equal((await alice.get("meal_list")).status, 401);
    assert.equal((await alice.post("login", { email: reset.email, password: "secret2" })).status, 200);
    assert.equal((await alice.get("meal_list")).status, 200);
    assert.ok((await guest.post("forgot_question", { email: "admin@smartfit.com" })).errors.email);
});
await test("every page opens without a PHP error", async () => {
    const pages = ["home", "login", "signup", "forgot-password", "profile", "workout", "goal", "schedule", "workout-history", "meal",
        "meal-history", "calorie", "water-tracker", "progress", "contact", "feedback", "admin"];
    for (const page of pages) {
        const response = await admin.fetch("index.php?page=" + page);
        const html = await response.text();
        assert.equal(response.status, 200, page);
        assert.ok(html.includes("</html>") && !/(Warning|Notice|Deprecated|Fatal error)<\/b>/.test(html), `${page} shows a PHP error`);
    }
});
await test("private files are hidden", async () => {
    const files = ["database/smartfit.sql", "config/database.php", "core/helpers.php", "routes/member1.php", "models/User.php", "controllers/AuthController.php",
        "views/site/home.php", "tests/db.cjs", "README.md", ".git/config"];
    // Windows ignores upper case and a dot at the end of a name, so those must be refused too.
    for (const file of files.flatMap(name => [name, name.toUpperCase(), name.replace("/", "./"), name + "."])) {
        assert.ok([403, 404].includes((await guest.fetch(file)).status), file);
    }
    assert.equal((await guest.fetch("public/js/app.js")).status, 200);
});
await test("only the admin can remove users, and they are logged out at once", async () => {
    assert.equal((await bob.get("admin_overview")).status, 403);
    const { users } = (await admin.get("admin_overview")).data;
    const mine = users.filter(user => user.email.endsWith(`${stamp}@test.com`)).map(user => user.id);
    assert.equal(mine.length, 3);
    assert.equal((await bob.post("admin_delete", { "ids[]": mine })).status, 403);
    assert.equal((await admin.post("admin_delete", { "ids[]": mine })).data.deleted, 3);
    assert.equal((await alice.get("meal_list")).status, 401);
});

console.log(`\n${count} passed${process.exitCode ? ", some FAILED" : ", all good"}`);
