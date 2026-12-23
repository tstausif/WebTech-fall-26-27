// Direct SQL for the tests: old sample rows and cleaning up. If XAMPP is elsewhere, set MYSQL to your mysql.exe.
const { execFileSync } = require("node:child_process");
const MYSQL = process.env.MYSQL ?? "D:/app/xampp/mysql/bin/mysql.exe";
module.exports = sql => execFileSync(MYSQL, ["-u", "root", "-N", "smartfit", "-e", sql]).toString().trim();
