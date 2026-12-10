<?php

namespace App\Http\Controllers;

class AccountController extends Controller
{
    /** Account security page: two-factor authentication. */
    public function security()
    {
        return view('account.security', ['user' => auth()->user()]);
    }
}
