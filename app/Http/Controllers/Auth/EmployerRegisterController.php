<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class EmployerRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register-employer');
    }

    public function register(Request $request)
{
    $request->validate([
        'company_name' => 'required|string|max:255',
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|unique:users,email',
        'phone' => 'required|string|max:20',
        'industry' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'password' => [
            'required',
            'string',
            'min:8',
            'regex:/[A-Z]/',      // must contain uppercase
            'regex:/[a-z]/',      // must contain lowercase
            'regex:/[0-9]/',      // must contain number
            'regex:/[@$!%*?&]/',  // must contain special character
            'confirmed',
        ],
        'country' => 'required|string|max:100',
        'website' => 'nullable|url|max:255',
        'company_role' => 'required|string|max:100',
        'company_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // ✅ handle logo upload BEFORE creating the user
    $logoPath = null;
    if ($request->hasFile('company_logo')) {
        $logoPath = $request->file('company_logo')->store('logos', 'public');
    }

    // ✅ now create the user
    $user = User::create([
        'company_name' => $request->company_name,
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'industry' => $request->industry,
        'location' => $request->location,
        'country' => $request->country,
        'website' => $request->website,
        'company_role' => $request->company_role,
        'company_logo' => $logoPath,
        'password' => Hash::make($request->password),
        'role' => 'employer',
    ]);

    Auth::login($user);
    return redirect()->route('user.dashboard')->with('success', 'Employer account created successfully!');
}

}
