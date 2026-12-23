// Removes only what the browser tests made: their emails end with @pwtest.example
const sql = require("../db.cjs");
module.exports = () => sql(["users", "contacts", "feedback"].map(table => `DELETE FROM ${table} WHERE email LIKE '%@pwtest.example';`).join(" ")
    + " DELETE FROM meal_ideas WHERE food_name LIKE 'PwIdea%';");
