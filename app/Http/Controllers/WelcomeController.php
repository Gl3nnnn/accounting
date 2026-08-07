<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class WelcomeController extends Controller
{
    public function __invoke()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('welcome');
    }
}
