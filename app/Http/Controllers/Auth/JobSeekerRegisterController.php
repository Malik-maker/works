<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class JobSeekerRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register-jobseeker');
    }

  

public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|unique:users,email',
        'phone' => 'required|string|max:20',
        'location' => 'required|string|max:255',
        'bio' => 'nullable|string|max:500',
        'password' => [
            'required',
            'string',
            'min:8',
            'regex:/[A-Z]/',     // Must contain uppercase
            'regex:/[a-z]/',     // Must contain lowercase
            'regex:/[0-9]/',     // Must contain number
            'regex:/[@$!%*?&]/', // Must contain special char
            'confirmed',
        ],
        'resume' => 'nullable|mimes:pdf,doc,docx|max:2048',
        'gender' => 'required|in:Male,Female,Other',
        'date_of_birth' => 'required|date',
        'nationality' => 'required|string|max:100',
    ]);

    // ✅ Handle resume upload with readable name
    $resumePath = null;
    if ($request->hasFile('resume')) {
        $file = $request->file('resume');
        $fileName = Str::slug($request->name) . '-resume.' . $file->getClientOriginalExtension();

        // Store with custom name
        $resumePath = $file->storeAs('resumes', $fileName, 'public');
    }

    // ✅ Create job seeker
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'location' => $request->location,
        'bio' => $request->bio,
        'password' => Hash::make($request->password),
        'role' => 'job_seeker',
        'resume' => $resumePath,
        'gender' => $request->gender,
        'date_of_birth' => $request->date_of_birth,
        'nationality' => $request->nationality,
    ]);

    // ✅ Log them in after registration
    Auth::login($user);

    return redirect()->route('user.dashboard')->with('success', 'Registration successful!');
}

}
