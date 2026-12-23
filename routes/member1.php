<?php
// Member 1 : Login, Sign Up, Forgot Password, Profile
return [
    // menu group => [page => label]
    'menu' => [
        'Account' => current_user() ? ['profile' => 'Profile'] : ['login' => 'Login', 'signup' => 'Sign Up'],
    ],

    // page => [controller, method, who may open it]
    'pages' => [
        'login'           => ['AuthController', 'loginPage', 'all'],
        'signup'          => ['AuthController', 'signupPage', 'all'],
        'forgot-password' => ['AuthController', 'forgotPage', 'all'],
        'profile'         => ['AuthController', 'profilePage', 'user'],
    ],

    // action => [HTTP method, controller, method, who may call it]
    'api' => [
        'signup'          => ['POST', 'AuthController', 'signup', 'all'],
        'login'           => ['POST', 'AuthController', 'login', 'all'],
        'logout'          => ['POST', 'AuthController', 'logout', 'all'],
        'forgot_question' => ['POST', 'AuthController', 'forgotQuestion', 'all'],
        'forgot_reset'    => ['POST', 'AuthController', 'forgotReset', 'all'],
        'profile_save'    => ['POST', 'AuthController', 'saveProfile', 'user'],
    ],
];
