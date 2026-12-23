# SmartFit

Fitness and meal planner. PHP, MySQL and AJAX, in the MVC pattern. No framework.

## Setup

1. Install XAMPP (PHP 8.2). The paths below use `C:\xampp`; change them if yours is elsewhere.
2. Put this folder at `C:\xampp\htdocs\smartfit`. Copy it, or link it from a Command Prompt:
   `mklink /J C:\xampp\htdocs\smartfit E:\WT_Project\smartfit`
3. In the XAMPP Control Panel, start **Apache** and **MySQL**.
4. Open http://localhost/phpmyadmin, choose **Import**, select `database/smartfit.sql`, press **Import**.
5. Open http://localhost/smartfit/

| Demo account | Password |
|---|---|
| admin@smartfit.com | admin123 |
| rahim@example.com (has sample data) | user1234 |
| nusrat@example.com (nutritionist) | user1234 |

If your MySQL has a password, copy `config/local.example.php` to `config/local.php` and put it there. Git ignores that file, so your password stays on your computer.

## Guides

- [PROJECT_GUIDE.md](PROJECT_GUIDE.md): how the project is built, who owns which files, how to add a page, design rules
- [GIT_GUIDE.md](GIT_GUIDE.md): how to push and merge from different GitHub accounts

## Test

Start Apache and MySQL first. Both tests make temporary users and remove them at the end.

- API and database: `node tests/api_test.mjs`
- Real browser (Microsoft Edge). Needs Playwright once: `npm install -g playwright`. Then, in PowerShell:

```
$env:NODE_PATH = npm root -g
node "$env:NODE_PATH\playwright\cli.js" test -c tests/browser
```

If XAMPP is not in `D:\app\xampp`, set `$env:MYSQL` to the full path of your `mysql.exe` first.
