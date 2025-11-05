<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminUserController extends Controller
{
    // List users + search
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = User::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
        }

        $users = $query->latest()->paginate(10);
        return view('admin.users.index', compact('users', 'search'));
    }

    // Create form
    public function create()
    {
        $roles = ['job_uploader', 'accountant', 'course_uploader', 'job_seeker', 'employer'];
        return view('admin.users.create', compact('roles'));
    }

    // Store new user
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'phone'         => 'nullable|string|max:20',
            'password'      => 'required|string|min:6',
            'role'          => 'required|string',
            'company_logo'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'resume'        => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        $data = $request->only([
            'name', 'email', 'phone', 'company_name', 'country', 'website', 'company_role', 
            'gender', 'date_of_birth', 'nationality', 'role_in_company', 'industry', 
            'location', 'role', 'bio'
        ]);

        $data['password'] = Hash::make($request->password);

        // Handle logo upload
        if ($request->hasFile('company_logo')) {
            $data['company_logo'] = $request->file('company_logo')->store('logos', 'public');
        }

        // Handle resume upload
        if ($request->hasFile('resume')) {
            $data['resume'] = $request->file('resume')->store('resumes', 'public');
        }

        User::create($data);

        return redirect()->route('admin.user.index')->with('success', 'User created successfully.');
    }

    // Show single user
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    // Edit form
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = ['job_uploader', 'accountant', 'course_uploader', 'job_seeker', 'employer'];
        return view('admin.users.edit', compact('user', 'roles'));
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => "required|email|unique:users,email,{$id}",
            'phone'         => 'nullable|string|max:20',
            'role'          => 'required|string',
            'password'      => 'nullable|string|min:6',
            'company_logo'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'resume'        => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        $data = $request->only([
            'name', 'email', 'phone', 'company_name', 'country', 'website', 'company_role', 
            'gender', 'date_of_birth', 'nationality', 'role_in_company', 'industry', 
            'location', 'role', 'bio'
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle logo upload
        if ($request->hasFile('company_logo')) {
            // delete old logo if exists
            if ($user->company_logo && Storage::disk('public')->exists($user->company_logo)) {
                Storage::disk('public')->delete($user->company_logo);
            }
            $data['company_logo'] = $request->file('company_logo')->store('logos', 'public');
        }

        // Handle resume upload
        if ($request->hasFile('resume')) {
            // delete old resume if exists
            if ($user->resume && Storage::disk('public')->exists($user->resume)) {
                Storage::disk('public')->delete($user->resume);
            }
            $data['resume'] = $request->file('resume')->store('resumes', 'public');
        }

        $user->update($data);

        return redirect()->route('admin.user.index')->with('success', 'User updated successfully.');
    }

    // Delete user
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Delete files
        if ($user->company_logo && Storage::disk('public')->exists($user->company_logo)) {
            Storage::disk('public')->delete($user->company_logo);
        }
        if ($user->resume && Storage::disk('public')->exists($user->resume)) {
            Storage::disk('public')->delete($user->resume);
        }

        $user->delete();

        return redirect()->route('admin.user.index')->with('success', 'User deleted successfully.');
    }
}
