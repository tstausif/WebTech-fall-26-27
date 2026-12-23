<?php
// Member 1 : Login, Sign Up, Forgot Password, Profile
class AuthController
{
    // ----- pages -----

    public function loginPage(): void
    {
        render('auth/login', ['title' => 'Login', 'script' => 'auth.js', 'init' => 'initLoginPage']);
    }

    public function signupPage(): void
    {
        render('auth/signup', ['title' => 'Sign Up', 'script' => 'auth.js', 'init' => 'initSignupPage']);
    }

    public function forgotPage(): void
    {
        render('auth/forgot-password', ['title' => 'Forgot Password', 'script' => 'auth.js', 'init' => 'initForgotPage']);
    }

    public function profilePage(): void
    {
        render('auth/profile', [
            'title' => 'Your Profile',
            'script' => 'auth.js',
            'init' => 'initProfilePage',
            'weight' => WeightLog::latest(user_id()),
            'goals' => Goal::forUser(user_id()),
        ]);
    }

    // ----- AJAX -----

    public function signup(): array
    {
        $input = new Validator($_POST);
        $user = [
            'full_name' => $input->text('full_name', 'Name', 3, 100),
            'email' => $input->email('email'),
            'gender' => $input->choice('gender', 'a gender', ['Male', 'Female']),
            'role' => $input->choice('role', 'an account type', User::SIGNUP_ROLES),
            'password' => $input->newPassword('password', 'confirm_password'),
            'question' => $input->choice('question', 'a question', User::QUESTIONS),
            'answer' => $input->text('answer', 'Answer', 2, 50),
        ];
        $input->check();
        if (!User::create($user)) {
            throw new ValidationError(['email' => 'This email already has an account']);
        }
        return ['email' => $user['email']];
    }

    public function login(): array
    {
        $input = new Validator($_POST);
        $email = $input->email('email');
        $input->check();
        $user = User::checkLogin($email, $input->raw('password'));
        if (!$user) {
            throw new ValidationError(['form' => 'Wrong email or password']);
        }
        log_in($user['id']);
        return ['page' => $user['role'] === 'Admin' ? 'admin' : 'home'];
    }

    public function logout(): array
    {
        $_SESSION = [];
        session_destroy();
        return [];
    }

    public function forgotQuestion(): array
    {
        $input = new Validator($_POST);
        $email = $input->email('email');
        $input->check();
        $question = User::securityQuestion($email);
        if ($question === null) {
            throw new ValidationError(['email' => 'No account found for this email']);
        }
        return ['question' => $question];
    }

    // shortcut: no limit on wrong answers. Add one (or email links) before putting this on the internet.
    public function forgotReset(): array
    {
        $input = new Validator($_POST);
        $email = $input->email('email');
        $answer = $input->text('answer', 'Answer', 2, 50);
        $password = $input->newPassword('password', 'confirm_password');
        $input->check();
        if (!User::resetPassword($email, $answer, $password)) {
            throw new ValidationError(['answer' => 'Wrong answer']);
        }
        return [];
    }

    public function saveProfile(): array
    {
        $input = new Validator($_POST);
        $name = $input->text('full_name', 'Name', 3, 100);
        $gender = $input->choice('gender', 'a gender', ['Male', 'Female']);
        $age = $input->int('age', 'Age', 1, 120);
        $height = $input->height();
        $weight = $input->weight();
        $goals = $input->choices('goals', 'goal', Goal::OPTIONS);
        $input->check();

        transaction(function () use ($name, $gender, $age, $height, $weight, $goals) {
            User::updateProfile(user_id(), $name, $gender, $age, $height);
            // The form is pre-filled with the last weight. Only a changed one is a new weigh-in.
            if ($weight !== WeightLog::latest(user_id())) {
                WeightLog::save(user_id(), today(), $weight);
            }
            Goal::replace(user_id(), $goals);
        });
        return [];
    }
}
