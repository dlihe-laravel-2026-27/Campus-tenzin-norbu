<?php

namespace App\Http\Controllers;
use App\Models\User;

abstract class Controller
{
    protected function currentStudent()
    {
        return User::where('email', 'alice@example.com')->firstOrfail();
    }
}
