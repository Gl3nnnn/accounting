<?php

namespace App\Http\Controllers;

use App\Models\LoginType;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class LoginTypeController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $query = LoginType::withCount('users');

        SortsIndex::apply($query, $request, [
            'code_login_type' => 'code_login_type',
            'desc_login_type' => 'desc_login_type',
            'access_level' => 'access_level',
        ], 'code_login_type', 'asc');

        $loginTypes = $query->get();

        return view('login_types.index', compact('loginTypes'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        return view('login_types.create');
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $validated = $request->validate([
            'code_login_type' => 'required|string|max:20|unique:login_type,code_login_type',
            'desc_login_type' => 'nullable|string|max:50',
            'access_level' => 'required|integer|min:1|max:5',
        ]);

        $permissionFields = [
            'is_admin', 'accounting', 'documents', 'fixed_assets', 'hris',
            'manufacturing', 'project', 'purchasing', 'scheduling', 'services', 'trading'
        ];

        $data = $validated;
        foreach ($permissionFields as $field) {
            $data[$field] = $request->has($field) ? 'Y' : 'N';
        }

        LoginType::create($data);

        return redirect('/login-types')->with('success', 'Role created successfully.');
    }

    public function edit(Request $request, string $id)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $loginType = LoginType::findOrFail($id);

        return view('login_types.edit', compact('loginType'));
    }

    public function update(Request $request, string $id)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $loginType = LoginType::findOrFail($id);

        $validated = $request->validate([
            'code_login_type' => 'required|string|max:20|unique:login_type,code_login_type,' . $id,
            'desc_login_type' => 'nullable|string|max:50',
            'access_level' => 'required|integer|min:1|max:5',
        ]);

        $permissionFields = [
            'is_admin', 'accounting', 'documents', 'fixed_assets', 'hris',
            'manufacturing', 'project', 'purchasing', 'scheduling', 'services', 'trading'
        ];

        $data = $validated;
        foreach ($permissionFields as $field) {
            $data[$field] = $request->has($field) ? 'Y' : 'N';
        }

        $loginType->update($data);

        return redirect('/login-types')->with('success', 'Role updated successfully.');
    }

    public function destroy(Request $request, string $id)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Unauthorized. Admin access required.');

        $loginType = LoginType::findOrFail($id);

        if ($loginType->users()->count() > 0) {
            return back()->withErrors(['delete' => 'Cannot delete a role that has assigned users.']);
        }

        $loginType->delete();

        return redirect('/login-types')->with('success', 'Role deleted successfully.');
    }
}
