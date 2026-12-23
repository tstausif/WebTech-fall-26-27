# Git guide for the group

How four people push to one project from four GitHub accounts without breaking each other's work.

**The three rules**

1. Nobody pushes to `main`. Work on your own branch and merge with a pull request.
2. Change only your own files. The list is in [PROJECT_GUIDE.md](PROJECT_GUIDE.md#who-owns-what).
3. Get the newest `main` before you start work, every time.

In the commands, replace `OWNER/REPO` with your repository and `USERNAME` with your GitHub username.

| When | Who | Read |
|---|---|---|
| Once | Group leader | Part 1 |
| Once | Every member | Parts 2 and 3 |
| Every time you work | Every member | Part 4 |
| When something goes wrong | Anyone | Parts 5 and 6 |

## Part 1: the leader prepares the repository (once)

The leader has the finished project in `E:\WT_Project\smartfit`. The leader puts only the **shared files** on `main`, so each member can add their own part from their own account. The finished files wait on a second branch, `full`.

1. On GitHub, create a new **empty** repository: no README, no .gitignore, no licence.
2. Open **Settings > Collaborators > Add people** and invite the other three. Each of them must accept the invitation in their email.
3. Save the finished project on the branch `full`:
   ```
   cd E:\WT_Project\smartfit
   git switch -c full
   git add -A
   git commit -m "Finished SmartFit project"
   ```
4. Get the empty repository in a new folder, and copy the finished branch into it:
   ```
   cd E:\
   git clone https://USERNAME@github.com/OWNER/REPO.git smartfit-team
   cd smartfit-team
   git branch -M main
   git fetch E:/WT_Project/smartfit full:full
   ```
5. Put the shared files on `main`, then push both branches. The second line is one long line:
   ```
   git checkout full -- .editorconfig .gitattributes .gitignore .htaccess README.md PROJECT_GUIDE.md GIT_GUIDE.md index.php api.php config core database tests controllers/.htaccess models/.htaccess models/Goal.php models/WeightLog.php routes/.htaccess views/.htaccess views/layout views/shared views/site/not-found.php public/css/style.css public/js/app.js public/images
   git commit -m "Add shared base"
   git push -u origin main
   git push origin full
   ```
6. Recommended: open **Settings > Branches**, add a rule for `main`, and tick **Require a pull request before merging**. GitHub offers this on free accounts only when the repository is public.

**Using the group's old repository instead?** It already has files on `main`. In step 4, add `git rm -r -q .` as the last line. The old files leave `main` but stay in the history.

## Part 2: every member sets up their computer (once)

1. Accept the invitation in your email.
2. Get the project:
   ```
   git clone https://USERNAME@github.com/OWNER/REPO.git smartfit
   cd smartfit
   ```
   With your username in the link, Git asks for the right account, even on a computer where a teammate has already logged in.
3. Tell Git who you are. Use the **same email as your GitHub account**, or GitHub will not count the commits as yours:
   ```
   git config user.name "Your Name"
   git config user.email "you@example.com"
   ```
4. Connect the folder to XAMPP and import the database: see [README.md](README.md#setup).

Two members on one computer? Each clones into a folder of their own and does step 3 there. The name and email count only for that folder.

## Part 3: every member adds their own part (once)

Read your files before you commit them. It is your part, and you should be able to explain it.

**Merge in this order: Member 1, 2, 3, then 4.** Member 4 is last because Home, Progress and Admin show data from the other parts. Everyone can prepare and push at the same time. Until Member 4 is merged, the home page says that it does not exist. That is normal.

1. Run the block for your number. The `git checkout` line is one long line.

   **Member 1**
   ```
   git switch -c member1-accounts
   git checkout origin/full -- routes/member1.php controllers/AuthController.php models/User.php views/auth public/js/auth.js public/css/auth.css
   git commit -m "Add login, sign up, forgot password and profile"
   git push -u origin member1-accounts
   ```

   **Member 2**
   ```
   git switch -c member2-workouts
   git checkout origin/full -- routes/member2.php controllers/WorkoutController.php models/Workout.php models/Schedule.php views/workout public/js/workout.js public/css/workout.css
   git commit -m "Add workouts, goals, schedule and workout history"
   git push -u origin member2-workouts
   ```

   **Member 3**
   ```
   git switch -c member3-nutrition
   git checkout origin/full -- routes/member3.php controllers/NutritionController.php models/Meal.php models/MealIdea.php models/CalorieResult.php models/WaterLog.php views/nutrition public/js/nutrition.js public/css/nutrition.css
   git commit -m "Add meals, calorie calculator and water tracker"
   git push -u origin member3-nutrition
   ```

   **Member 4**
   ```
   git switch -c member4-site
   git checkout origin/full -- routes/member4.php controllers/SiteController.php controllers/ProgressController.php controllers/AdminController.php models/Message.php views/site views/progress views/admin public/js/site.js public/css/site.css
   git commit -m "Add home, progress, contact, feedback and admin"
   git push -u origin member4-site
   ```

2. On GitHub, click **Compare & pull request**. Check that it says `base: main`, then create it.
3. A teammate reads it and clicks **Merge pull request**.
4. When all four are merged, everyone gets the complete project:
   ```
   git switch main
   git pull
   ```
5. The leader deletes the helper branch: `git push origin --delete full`

## Part 4: everyday work

**Start** from the newest `main`, on a new branch:
```
git switch main
git pull
git switch -c member3-recipes
```

**Save** your work often, in small commits:
```
git status
git add routes/member3.php views/nutrition public/js/nutrition.js
git commit -m "Add recipes page"
```
Look at `git status` before every commit. If it lists a file that is not yours, do not add it.

**Before you push**, bring in what the others merged, and test again:
```
git fetch
git merge origin/main
git push -u origin member3-recipes
```

**Finish**: open a pull request, a teammate checks and merges it, then delete the branch on GitHub. Start the next task from the top, with a new branch.

### If you change the database

Edit only your own section in `database/smartfit.sql`, and write in the pull request that the database changed. After the merge, everyone drops the `smartfit` database in phpMyAdmin and imports the file again. This deletes the test data on that computer.

## Part 5: when Git says CONFLICT

Two people changed the same lines. Nothing is lost.

1. Run `git status`. Files under **both modified** have the conflict.
2. Open each one. Git has marked both versions:
   ```
   <<<<<<< HEAD
   your version
   =======
   the version from main
   >>>>>>> origin/main
   ```
3. Keep the right lines, or both, and delete the three marker lines. In VS Code you can click **Accept Current**, **Accept Incoming** or **Accept Both**. If the lines are a teammate's, ask them.
4. Test the page, then finish:
   ```
   git add path/to/the/file
   git commit --no-edit
   git push
   ```

To stop and go back to how it was before the merge: `git merge --abort`

## Part 6: common problems

| Problem | What to do |
|---|---|
| `Permission denied` or `403` when pushing | Git is using another account. Run `git remote set-url origin https://USERNAME@github.com/OWNER/REPO.git` and push again. If it still fails, open Windows **Credential Manager > Windows Credentials**, remove the `github.com` entries, and push again. Also check that you accepted the invitation. |
| `Repository not found` | The link is wrong, or you have not accepted the invitation. |
| `rejected (fetch first)` or `(non-fast-forward)` | Somebody pushed to the same branch. Run `git pull --no-rebase`, then push again. |
| You worked on `main` by mistake, not committed yet | `git switch -c member3-my-change`. Your changes come with you. |
| You committed to `main` by mistake, not pushed yet | `git branch member3-my-change`, then `git reset --keep origin/main`, then `git switch member3-my-change` |
| GitHub shows your commits without your picture | The email in `git config user.email` is not the one in your GitHub account. Fix it for the next commits. |
| You want to throw away changes in one file | `git restore path/to/file`. This cannot be undone. |

**Never run** `git push --force`. It can delete your teammates' work from GitHub.

## Why this project should merge cleanly

- Each member has their own routes, controllers, views, CSS and JavaScript, so two people rarely open the same file.
- `.gitattributes` gives every computer the same line endings. Without it, saving a file on another computer can mark every line as changed.
- `config/local.php` stays out of Git, so database passwords never collide.

Conflicts can still happen in the shared files. That is why the group talks before changing those.
