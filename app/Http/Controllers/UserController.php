<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LoginType;
use Illuminate\Http\Request;
use App\Support\SortsIndex;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $query = User::with('loginType');

        SortsIndex::apply($query, $request, [
            'login_name' => 'login_name',
            'is_admin' => 'is_admin',
            'created_at' => 'created_at',
        ], 'created_at');

        $users = $query->get();

        return view('users.index', compact('users'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $loginTypes = LoginType::orderBy('code_login_type')->get();

        return view('users.create', compact('loginTypes'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $validated = $request->validate([
            'login_name' => 'required|string|max:20|unique:login,login_name',
            'password' => 'required|string|min:6|confirmed',
            'login_type_id' => 'required|exists:login_type,id',
            'is_admin' => 'required|in:Y,N',
            'employee_id' => 'nullable|uuid',
        ]);

        $user = new User();
        $user->login_name = $validated['login_name'];
        $user->password = Hash::make($validated['password']); // Laravel standard hash
        $user->login_type_id = $validated['login_type_id'];
        $user->is_admin = $validated['is_admin'];
        $user->employee_id = $validated['employee_id'] ?? null;
        $user->password_upgraded_at = now();
        $user->save();

        return redirect('/users')->with('success', 'User created successfully.');
    }

    public function edit(Request $request, string $id)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $user = User::findOrFail($id);
        $loginTypes = LoginType::orderBy('code_login_type')->get();

        return view('users.edit', compact('user', 'loginTypes'));
    }

    public function update(Request $request, string $id)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $user = User::findOrFail($id);

        $validated = $request->validate([
            'login_name' => 'required|string|max:20|unique:login,login_name,' . $id,
            'password' => 'nullable|string|min:6|confirmed',
            'login_type_id' => 'required|exists:login_type,id',
            'is_admin' => 'required|in:Y,N',
            'employee_id' => 'nullable|uuid',
        ]);

        $user->login_name = $validated['login_name'];
        $user->login_type_id = $validated['login_type_id'];
        $user->is_admin = $validated['is_admin'];
        $user->employee_id = $validated['employee_id'] ?? null;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
            $user->password_upgraded_at = now();
        }

        $user->save();

        return redirect('/users')->with('success', 'User updated successfully.');
    }

    public function destroy(Request $request, string $id)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $user = User::findOrFail($id);

        // Prevent deleting current user
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['delete' => 'Cannot delete the currently logged in user.']);
        }

        $user->delete();

        return redirect('/users')->with('success', 'User deleted successfully.');
    }
}
