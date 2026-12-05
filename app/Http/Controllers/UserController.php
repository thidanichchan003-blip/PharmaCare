<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::with('roles')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('Username', 'like', "%{$search}%")
                      ->orWhere('FullName', 'like', "%{$search}%")
                      ->orWhere('Email', 'like', "%{$search}%");
                });
            })
            ->orderBy('UserID')
            ->get();

        return view('users.index', compact('users', 'search'));
    }

    public function create()
    {
        $roles = Role::where('IsActive', 1)->get();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Username' => 'required|string|max:100|unique:Users,Username',
            'FullName' => 'required|string|max:150',
            'Email' => 'nullable|email|max:150',
            'Phone' => 'nullable|string|max:30',
            'Password' => 'required|min:8|confirmed',
            'RoleID' => [
                'required',
                Rule::exists('Roles', 'RoleID')
                    ->where('IsActive', 1)
            ]
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'Username' => $request->Username,
                'FullName' => $request->FullName,
                'Email' => $request->Email,
                'Phone' => $request->Phone,
                'PasswordHash' => Hash::make($request->Password),
                'Status' => 1
            ]);

            $user->roles()->attach($request->RoleID);
        });

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);

        $roles = Role::where('IsActive', 1)->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'Username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('Users', 'Username')
                    ->ignore($id, 'UserID')
            ],
            'FullName' => 'required|string|max:150',
            'Email' => 'nullable|email|max:150',
            'Phone' => 'nullable|string|max:30',
            'Password' => 'nullable|min:8|confirmed',
            'RoleID' => [
                'required',
                Rule::exists('Roles', 'RoleID')
                    ->where('IsActive', 1)
            ],
            'Status' => 'required|boolean'
        ]);

        // Prevent administrator from removing own access
        if ((int) auth()->id() === (int) $id) {
            $role = Role::findOrFail($request->RoleID);

            if (!$request->boolean('Status') ||
                $role->RoleName !== 'Admin') {
                return back()->withInput()->withErrors([
                    'Status' => 'You cannot remove your own admin access.'
                ]);
            }
        }

        DB::transaction(function () use ($request, $user) {
            $user->Username = $request->Username;
            $user->FullName = $request->FullName;
            $user->Email = $request->Email;
            $user->Phone = $request->Phone;
            $user->Status = $request->Status;

            if ($request->filled('Password')) {
                $user->PasswordHash =
                    Hash::make($request->Password);
            }

            $user->save();

            $user->roles()->sync([$request->RoleID]);
        });

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        if ((int) auth()->id() === (int) $id) {
            return back()->with(
                'error',
                'You cannot deactivate your own account.'
            );
        }

        $user = User::findOrFail($id);

        $user->update([
            'Status' => 0
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User deactivated successfully.');
    }
}