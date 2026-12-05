<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')
            ->orderBy('RoleID')
            ->get();

        return view('roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'RoleName' => 'required|string|max:100|unique:Roles,RoleName',
            'Description' => 'nullable|string|max:255'
        ]);

        Role::create(array_merge($data, [
            'IsActive' => 1
        ]));

        return back()->with('success', 'Role created successfully.');
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        if ($role->RoleName === 'Admin') {
            return back()->with('error', 'Admin role is protected.');
        }

        $data = $request->validate([
            'RoleName' => [
                'required',
                'string',
                'max:100',
                Rule::unique('Roles', 'RoleName')
                    ->ignore($role->RoleID, 'RoleID')
            ],
            'Description' => 'nullable|string|max:255',
            'IsActive' => 'required|boolean'
        ]);

        $role->update($data);

        return back()->with('success', 'Role updated successfully.');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        if ($role->RoleName === 'Admin') {
            return back()->with('error', 'Admin role is protected.');
        }

        $role->update(['IsActive' => 0]);

        return back()->with('success', 'Role deactivated successfully.');
    }
}