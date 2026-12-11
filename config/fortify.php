<?php

use Laravel\Fortify\Features;

return [

    'guard' => 'web',

    'passwords' => 'users',

    // Users sign in with their email address.
    'username' => 'email',
    'email' => 'email',
    'lowercase_usernames' => true,

    // Where users go after logging in (when there is no "intended" page).
    'home' => '/',

    'prefix' => '',
    'domain' => null,
    'middleware' => ['web'],

    /*
     * Login is limited to 5 attempts per minute for each email + IP address.
     * The limiters themselves are defined in App\Providers\FortifyServiceProvider.
     */
    'limiters' => [
        'login' => 'login',
        'two-factor' => 'two-factor',
    ],

    // We use our own Blade pages (see FortifyServiceProvider).
    'views' => true,

    'features' => [
        Features::registration(),
        Features::resetPasswords(),   // "Forgot your password?"
        Features::twoFactorAuthentication([
            'confirm' => true,          // the user must enter a code once before 2FA is switched on
            'confirmPassword' => true,  // asks for the password before changing 2FA settings
        ]),
    ],

];
