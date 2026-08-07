<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login_name' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('login_name', $credentials['login_name'])->first();

        if ($user) {
            // 1. Try Laravel hashed password
            if ($user->password && Hash::check($credentials['password'], $user->password)) {
                return $this->authenticated($request, $user);
            }

            // 2. Optional fallback to legacy plain-text password (transition only)
            if (config('app.legacy_plaintext_fallback') && $user->login_pass === $credentials['password']) {
                // Upgrade password to hash
                $user->password = Hash::make($credentials['password']);
                $user->password_upgraded_at = now();
                $user->save();

                $user = User::find($user->id);

                return $this->authenticated($request, $user);
            }
        }

        Log::warning('Authentication failed', ['login_name' => $credentials['login_name'], 'user_id' => $user?->id ?? null]);

        return back()->withErrors([
            'login_name' => 'The provided credentials do not match our records.',
        ])->onlyInput('login_name');
    }

    protected function authenticated(Request $request, User $user)
    {
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Map legacy session variables for compatibility
        $request->session()->put('login_id', $user->id);
        $request->session()->put('login_name', $user->login_name);
        $request->session()->put('is_admin', $user->isAdmin());
        $request->session()->put('dept', $user->loginType->code_login_type ?? '');
        $request->session()->put('login_type', $user->loginType->code_login_type ?? '');
        $request->session()->put('is_logged', true);

        $request->session()->save();

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
