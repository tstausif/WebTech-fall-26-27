// What a real user does, in a real browser. Each test signs up its own user.
const { test: base, expect } = require('playwright/test');
const PW = 'secret1';
let n = 0;
// Every test fails on a JS error, a dialog nobody expected, or a 5xx reply.
const test = base.extend({
  page: async ({ page }, use) => {
    const bad = [];
    page.on('pageerror', e => bad.push('JS: ' + e.message));
    page.on('response', r => { if (r.status() >= 500 || r.status() === 404) bad.push(r.status() + ' ' + r.url()); });
    page.bad = bad;
    await use(page);
    expect(bad).toEqual([]);
  },
});
const go = (page, p) => page.goto('index.php?page=' + p);
const press = (page, name) => page.getByRole('button', { name, exact: true }).click();
const newMail = () => `u${Date.now()}${process.pid}${n++}@pwtest.example`;
async function signup(page, { role = 'User', mail = newMail(), name = 'Play Wright' } = {}) {
  await go(page, 'signup');
  await page.getByLabel('Full Name:').fill(name);
  await page.getByLabel('Email:').fill(mail);
  await page.getByLabel('Female', { exact: true }).check();
  await page.getByLabel('Account Type:').selectOption(role);
  await page.getByLabel('New Password:').fill(PW);
  await page.getByLabel('Confirm Password:').fill(PW);
  await page.getByLabel('Security Question:').selectOption({ index: 1 });
  await page.getByLabel('Your Answer:').fill('Dhaka');
  await press(page, 'Create Account');
  await expect(page.getByText('Account created for')).toBeVisible();
  return mail;
}
async function login(page, mail, pw = PW) {
  await go(page, 'login');
  await page.getByLabel('Email:').fill(mail);
  await page.getByLabel('Password:').fill(pw);
  await press(page, 'Login');
}
async function member(page, o) { const m = await signup(page, o); await login(page, m); await expect(page.getByText('Welcome back')).toBeVisible(); return m; }
async function addMeal(page, type, food, kcal, date) {
  await page.getByLabel('Meal Type:').selectOption(type);
  await page.getByLabel('Food Item:').fill(food);
  await page.getByLabel('Calories (kcal):').fill(String(kcal));
  if (date) await page.getByLabel('Date:').fill(date);
  await press(page, 'Save Meal');
  await expect(page.locator('#mealForm .message')).toContainText('Saved: ' + food);
}
const row = (page, text) => page.getByRole('row').filter({ hasText: text });
const day = back => new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Dhaka' }).format(Date.now() - back * 864e5);

test('M1 signup errors, duplicate email, wrong password, logout, back button', async ({ page }) => {
  const mail = await signup(page);
  await page.getByLabel('Full Name:').fill('Second One'); await page.getByLabel('Email:').fill(mail);
  await page.getByLabel('Male', { exact: true }).check(); await page.getByLabel('Account Type:').selectOption('User');
  await page.getByLabel('New Password:').fill(PW); await page.getByLabel('Confirm Password:').fill('different');
  await page.getByLabel('Security Question:').selectOption({ index: 1 }); await page.getByLabel('Your Answer:').fill('x1');
  await press(page, 'Create Account'); await expect(page.getByText('Password does not match')).toBeVisible();
  await page.getByLabel('Confirm Password:').fill(PW);
  await press(page, 'Create Account'); await expect(page.getByText('This email already has an account')).toBeVisible();
  await login(page, mail, 'wrongpw'); await expect(page.getByText('Wrong email or password')).toBeVisible();
  await login(page, mail); await expect(page.getByText('Welcome back')).toBeVisible();
  await go(page, 'meal'); await page.getByRole('link', { name: /Logout/ }).click(); await page.waitForURL(/page=login/);
  await page.goBack(); await expect(page).toHaveURL(/page=login/);
});
test('M1 forgot password', async ({ page }) => {
  const mail = await signup(page);
  await go(page, 'forgot-password');
  await page.locator('#questionForm').getByLabel('Email:').fill(mail); await press(page, 'Next');
  const f = page.locator('#resetForm');
  await f.locator('#answer').fill('wrong'); await f.getByLabel('New Password:').fill('changed1'); await f.getByLabel('Confirm Password:').fill('changed1');
  await press(page, 'Reset Password'); await expect(page.getByText('Wrong answer')).toBeVisible();
  await f.locator('#answer').fill('DHAKA '); await press(page, 'Reset Password'); await expect(page.getByText('Password changed')).toBeVisible();
  await login(page, mail, 'changed1'); await expect(page.getByText('Welcome back')).toBeVisible();
});
test('M1 profile is saved and fills other pages', async ({ page }) => {
  await member(page);
  await go(page, 'profile');
  await page.getByLabel('Full Name:').fill("O'Neil <b>x</b>"); await page.getByLabel('Age:').fill('30');
  await page.getByLabel('Height (cm):').fill('165'); await page.getByLabel('Weight (kg):').fill('60.5');
  await press(page, 'Save Profile'); await expect(page.getByText('Select at least one goal')).toBeVisible();
  await page.getByLabel('Build muscle').check(); await press(page, 'Save Profile'); await expect(page.getByText('Profile saved.')).toBeVisible();
  await page.reload(); await expect(page.getByLabel('Full Name:')).toHaveValue("O'Neil <b>x</b>"); await expect(page.getByLabel('Build muscle')).toBeChecked();
  await go(page, 'calorie'); await expect(page.getByLabel('Weight (kg):')).toHaveValue('60.5'); await expect(page.getByLabel('Age:')).toHaveValue('30');
  await go(page, 'goal'); await expect(page.getByLabel('Build muscle')).toBeChecked();
});
test('M2 workout, history, goal, schedule', async ({ page }) => {
  await member(page);
  await go(page, 'workout'); await page.getByLabel('Minutes for each:').fill('25');
  await press(page, 'Mark Complete'); await expect(page.getByText('Select at least one workout')).toBeVisible();
  await page.getByLabel('Cycling').check(); await page.getByLabel('Stretching').check(); await press(page, 'Mark Complete');
  await expect(page.getByText('2 workout(s) saved.')).toBeVisible();
  await go(page, 'workout-history'); await expect(page.locator('#workoutRows tr')).toHaveCount(2);
  await row(page, 'Cycling').getByRole('checkbox').check(); await press(page, 'Remove Selected');
  await expect(page.getByText('1 removed.')).toBeVisible(); await page.reload(); await expect(page.locator('#workoutRows tr')).toHaveCount(1);
  await go(page, 'goal'); await page.getByLabel('Lose weight').check(); await page.getByLabel('Workouts per week:').fill('6'); await press(page, 'Save Goal');
  await expect(page.getByText('Goal saved.')).toBeVisible(); await page.reload(); await expect(page.getByLabel('Workouts per week:')).toHaveValue('6');
  await go(page, 'schedule'); await page.getByLabel('Sunday').check(); await page.getByLabel('Monday').check();
  await page.getByLabel('Workout:').selectOption('Rest Day'); await page.getByLabel('Time:').fill('18:15'); await press(page, 'Add to Schedule');
  await expect(page.locator('#scheduleRows tr')).toHaveCount(2); await expect(page.locator('#scheduleRows tr').first()).toContainText('Monday');
});
test('M3 meals: idea, bad input, history, edit, delete, reload', async ({ page }) => {
  await member(page);
  await go(page, 'meal'); await expect(page.locator('#mealIdeas tr').first()).toBeVisible();
  await row(page, 'Fruit & Yogurt').getByRole('button', { name: 'Use' }).click();
  await expect(page.getByLabel('Food Item:')).toHaveValue('Fruit & Yogurt'); await press(page, 'Save Meal'); await expect(page.locator('#mealForm .message')).toContainText('Saved:');
  await page.getByLabel('Meal Type:').selectOption('Lunch'); await page.getByLabel('Food Item:').fill('    '); await page.getByLabel('Calories (kcal):').fill('10');
  await press(page, 'Save Meal'); await expect(page.getByText('Enter the food item')).toBeVisible();
  await page.getByLabel('Food Item:').fill('Big'); await page.getByLabel('Calories (kcal):').fill('5001'); await press(page, 'Save Meal');
  expect(await page.getByLabel('Calories (kcal):').evaluate(e => e.validity.rangeOverflow)).toBe(true);
  await addMeal(page, 'Lunch', '<img src=x onerror=alert(1)>', 500);
  await addMeal(page, 'Dinner', 'Yesterday rice', 400, day(1));
  await go(page, 'meal-history'); await expect(page.locator('#mealRows tr')).toHaveCount(2); await expect(page.locator('#mealTotal')).toHaveText('700 kcal');
  await row(page, 'onerror').getByRole('button', { name: 'Edit' }).click();
  await page.locator('#editForm').getByLabel('Calories (kcal):').fill('550'); await press(page, 'Save Changes');
  await expect(page.getByText('Meal updated.')).toBeVisible(); await expect(page.locator('#mealTotal')).toHaveText('750 kcal'); await expect(page.locator('#editForm')).toBeHidden();
  await press(page, 'Show All Days'); await expect(page.locator('#mealRows tr')).toHaveCount(3); await expect(page.locator('#mealTotal')).toHaveText('1150 kcal');
  await page.getByLabel('Day', { exact: true }).fill(day(1)); await press(page, 'Show Day'); await expect(page.locator('#mealTotal')).toHaveText('400 kcal');
  await press(page, 'Delete Selected'); await expect(page.getByText('Select at least one meal')).toBeVisible();
  await page.locator('#mealRows').getByRole('checkbox').check(); await press(page, 'Delete Selected'); await expect(page.getByText('No meals found.')).toBeVisible();
  await page.reload(); await expect(page.locator('#mealTotal')).toHaveText('750 kcal');
});
test('M3 double click saves one meal', async ({ page }) => {
  await member(page); await go(page, 'meal');
  await page.getByLabel('Meal Type:').selectOption('Snack'); await page.getByLabel('Food Item:').fill('Nuts'); await page.getByLabel('Calories (kcal):').fill('100');
  await page.getByRole('button', { name: 'Save Meal' }).dblclick(); await expect(page.locator('#mealForm .message')).toContainText('Saved');
  await go(page, 'meal-history'); await expect(page.locator('#mealRows tr')).toHaveCount(1); await expect(page.locator('#mealRows')).toContainText('Nuts');
});
test('M3 calorie target and water', async ({ page }) => {
  await member(page);
  await go(page, 'calorie'); await page.getByLabel('Age:').fill('30'); await page.getByLabel('Male', { exact: true }).check();
  await page.getByLabel('Weight (kg):').fill('70'); await page.getByLabel('Height (cm):').fill('170'); await page.getByLabel('Activity Level:').selectOption('Sedentary');
  await press(page, 'Calculate Estimate'); await expect(page.locator('#calorieResult')).toContainText('1941 kcal/day');
  await page.reload(); await expect(page.locator('#calorieResult')).toContainText('1941');
  await go(page, 'meal'); await addMeal(page, 'Lunch', 'Rice', 500); await go(page, 'meal-history'); await expect(page.locator('#mealTotal')).toHaveText('500 of 1941 kcal');
  await go(page, 'water-tracker'); await page.getByLabel('Weight (kg):').fill('60'); await page.getByLabel(/glasses/).fill('3'); await press(page, 'Save Water Intake');
  await expect(page.locator('#waterResult')).toContainText('Remaining: 1350 ml'); await page.getByLabel(/glasses/).fill('9'); await press(page, 'Save Water Intake');
  await expect(page.locator('#waterResult')).toContainText('Goal reached!'); await page.reload(); await expect(page.locator('#waterResult')).toContainText('Drunk: 2250 ml');
});
test('M3 nutritionist manages ideas, another user sees them', async ({ page, browser }) => {
  await member(page, { role: 'Nutritionist' });
  await page.getByRole('link', { name: 'Manage Meal Ideas' }).first().click();
  const food = 'PwIdea' + Date.now();
  await page.getByLabel('Meal Type:').selectOption('Dinner'); await page.getByLabel('Food Item:').fill(food); await page.getByLabel('Calories (kcal):').fill('333');
  await press(page, 'Save Idea'); await expect(row(page, food)).toContainText('333 kcal');
  await row(page, food).getByRole('button', { name: 'Edit' }).click(); await page.getByLabel('Calories (kcal):').fill('344'); await press(page, 'Save Idea');
  await expect(row(page, food)).toHaveCount(1); await expect(row(page, food)).toContainText('344 kcal');
  const other = await (await browser.newContext()).newPage(); await member(other);
  await expect(other.getByRole('link', { name: 'Manage Meal Ideas' })).toHaveCount(0);
  await go(other, 'meal-ideas'); await expect(other).toHaveURL(/page=home/);
  await go(other, 'meal'); await expect(row(other, food)).toContainText('344');
  await row(page, food).getByRole('checkbox').check(); await press(page, 'Delete Selected'); await expect(row(page, food)).toHaveCount(0);
});
test('users do not see each other\'s meals', async ({ page, browser }) => {
  await member(page); await go(page, 'meal'); await addMeal(page, 'Lunch', 'Private lunch', 500);
  const other = await (await browser.newContext()).newPage(); await member(other);
  await go(other, 'meal-history'); await expect(other.getByText('No meals found.')).toBeVisible();
});
test('M4 progress, contact, feedback, FAQ', async ({ page }) => {
  await member(page);
  await go(page, 'progress'); await expect(page.locator('#bmi')).toContainText('Enter your measurements'); await expect(page.locator('#thisWeek')).toHaveText('0 of 4');
  await page.getByLabel('Height (cm):').fill('180'); await page.getByLabel('Weight (kg):').fill('81'); await press(page, 'Save Weight');
  await expect(page.locator('#bmi')).toContainText('25.0'); await expect(page.locator('#weightRows tr')).toHaveCount(1);
  await go(page, 'contact'); await expect(page.getByLabel('Full Name:')).toHaveValue('Play Wright'); await page.getByLabel('Message:').fill('Hello from Playwright'); await press(page, 'Send Message');
  await expect(page.getByText('We received your message')).toBeVisible();
  await go(page, 'feedback'); await press(page, 'Is my data saved?'); await expect(page.getByText('are saved in your account')).toBeVisible();
  await page.getByLabel('4', { exact: true }).check(); await page.getByLabel('Comment:').fill('Really useful app'); await press(page, 'Send Feedback');
  await expect(page.getByText('You rated us 4/5')).toBeVisible();
});
test('M4 admin: normal user refused, cancel keeps, confirm removes and logs out', async ({ page, browser }) => {
  const ctx = await (await browser.newContext()).newPage(); const mail = await member(ctx);
  await go(ctx, 'admin'); await expect(ctx).toHaveURL(/page=home/);
  await login(page, 'admin@smartfit.com', 'admin123'); await page.waitForURL(/page=admin$/);
  await expect(row(page, 'admin@smartfit.com').getByRole('checkbox')).toHaveCount(0);
  await row(page, mail).getByRole('checkbox').check();
  page.once('dialog', d => d.dismiss()); await press(page, 'Remove Selected'); await page.waitForTimeout(400); await expect(row(page, mail)).toHaveCount(1);
  page.once('dialog', d => d.accept()); await press(page, 'Remove Selected'); await expect(row(page, mail)).toHaveCount(0);
  await go(ctx, 'meal'); await expect(ctx).toHaveURL(/page=login/);
});
test('guest is sent to login from every private page', async ({ page }) => {
  for (const p of ['profile', 'workout', 'goal', 'schedule', 'workout-history', 'meal', 'meal-history', 'calorie', 'water-tracker', 'progress', 'meal-ideas', 'admin']) {
    await go(page, p); await expect(page, p).toHaveURL(/page=login/);
  }
});
test('server down shows a message, not silence', async ({ page }) => {
  await member(page); await go(page, 'meal'); await page.route('**/api.php*', r => r.abort());
  await page.getByLabel('Meal Type:').selectOption('Snack'); await page.getByLabel('Food Item:').fill('Nuts'); await page.getByLabel('Calories (kcal):').fill('100');
  await press(page, 'Save Meal'); await expect(page.getByText('Could not reach the server')).toBeVisible(); await expect(page.getByRole('button', { name: 'Save Meal' })).toBeEnabled();
});
test('every menu link opens, and pages fit a phone screen', async ({ page }) => {
  await member(page, { role: 'Nutritionist' });
  await go(page, 'meal'); await addMeal(page, 'Breakfast', 'Chicken, Rice & Vegetables', 550);
  const links = await page.locator('.topnav a[href*="page="]').evaluateAll(a => a.map(x => x.href)); expect(links.length).toBe(14);
  await page.setViewportSize({ width: 390, height: 800 });
  const wide = [];
  for (const l of links) { await page.goto(l); await expect(page.locator('h1')).toBeVisible(); await page.waitForLoadState('networkidle');
    const over = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth); if (over > 0) wide.push(l.split('page=')[1] + ' +' + over + 'px'); }
  expect(wide).toEqual([]);
});
