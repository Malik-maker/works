<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PostedJob;
use App\Models\Category;
use App\Models\Industry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AdminJobPostingController extends Controller
{
  // Display all jobs
//   public function index()
//   {
//       $jobs = PostedJob::with(['category', 'industry'])
//           ->latest()
//           ->paginate(10);

//       return view('admin.jobs.index', compact('jobs'));
//   }

  public function index()
  {
      $jobs = PostedJob::with(['employer','category', 'industry'])->latest()->paginate(10);
      return view('admin.jobs.index', compact('jobs'));
  }

public function create()
{
    $categories = Category::all();
    $industries = Industry::all();

    // Fetch id, company_name, company_logo, email, and phone for display
    $employers = User::where('role', 'employer')->get(['id', 'company_name', 'company_logo', 'email', 'phone']);

    return view('admin.jobs.create', compact('employers', 'categories', 'industries'));
}

public function store(Request $request)
{
    $request->validate([
        'job_title' => 'required|string|max:255',
        'company_option' => 'required|string', // 'existing' or 'manual'
        'employer_id' => 'nullable|exists:users,id',
        'company_name' => 'nullable|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'industry_id' => 'required|exists:industries,id',
        'job_type' => 'required|string',
        'location' => 'nullable|string|max:255',
        'salary_range' => 'nullable|string|max:255',
        'job_description' => 'required|string',
        'role_description' => 'nullable|array',
        'qualifications' => 'nullable|array',
        'requirements' => 'nullable|array',
        'deadline' => 'required|date|after:today',
        'company_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // company logo
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
    ]);

    // Determine company info
    $companyName = null;
    $companyLogo = null;
    $companyEmail = null;
    $companyPhone = null;

    if ($request->company_option === 'existing') {
        $employer = User::find($request->employer_id);
        $companyName = $employer?->company_name;
        $companyLogo = $employer?->company_logo;
        $companyEmail = $employer?->email;
        $companyPhone = $employer?->phone;
    } else {
        // Manual company input
        $companyName = $request->company_name;
        $companyEmail = $request->email;
        $companyPhone = $request->phone;

        // Handle uploaded company logo for manual company
        if ($request->hasFile('company_logo')) {
            $companyLogo = $request->file('company_logo')->store('logos', 'public');
        }
    }

    // Create job post
    PostedJob::create([
        'company_name' => $companyName,
        'company_logo' => $companyLogo,
        'email' => $companyEmail,
        'phone' => $companyPhone,
        'employer_id' => $request->employer_id,
        'job_title' => $request->job_title,
        'category_id' => $request->category_id,
        'industry_id' => $request->industry_id,
        'job_type' => $request->job_type,
        'location' => $request->location,
        'salary_range' => $request->salary_range,
        'job_description' => $request->job_description,
        'role_description' => $request->role_description,
        'qualifications' => $request->qualifications,
        'requirements' => $request->requirements,
        'deadline' => $request->deadline,
        'posted_by' => auth()->id(),
    ]);

    return redirect()->route('admin.jobs.index')->with('success', 'Job posted successfully!');
}


    public function edit($id)
    {   $job = PostedJob::findOrFail($id);
        $categories = Category::all();
        $industries = Industry::all();
        $employers = User::where('role', 'employer')->get(['id', 'company_name']);
        return view('admin.jobs.edit', compact('job', 'employers','categories', 'industries'));
    }

    public function update(Request $request, $id)
    {
        $job = PostedJob::findOrFail($id);
    
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'employer_id' => 'nullable|exists:users,id',
            'company_name' => 'nullable|string|max:255', // still validated but not updated manually
            'category_id' => 'required|exists:categories,id',
            'industry_id' => 'required|exists:industries,id',
            'job_type' => 'required|in:full_time,part_time,remote,internship,contract',
            'location' => 'nullable|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'job_description' => 'required|string',
            'role_description' => 'nullable|array',
            'qualifications' => 'nullable|array',
            'requirements' => 'nullable|array',
            'deadline' => 'required|date|after:today',
            'status' => 'nullable|string|in:active,draft,closed',
        ]);
    
        // 🔹 Fetch existing employer details and lock company name
        if ($job->employer_id) {
            $employer = User::find($job->employer_id);
            if ($employer) {
                $validated['employer_id'] = $employer->id;
                $validated['company_name'] = $employer->company_name ?? $job->company_name ?? 'Unknown Company';
                $validated['email'] = $employer->email ?? $job->email ?? null;
                $validated['phone'] = $employer->phone ?? $job->phone ?? null;
            } else {
                // fallback if employer was deleted
                $validated['company_name'] = $job->company_name;
                $validated['email'] = $job->email ?? null;
                $validated['phone'] = $job->phone ?? null;
            }
        }
    
        // 🔹 Encode arrays safely
        $validated['role_description'] = !empty($request->role_description)
            ? json_encode(array_filter($request->role_description))
            : json_encode([]);
    
        $validated['qualifications'] = !empty($request->qualifications)
            ? json_encode(array_filter($request->qualifications))
            : json_encode([]);
    
        $validated['requirements'] = !empty($request->requirements)
            ? json_encode(array_filter($request->requirements))
            : json_encode([]);
    
        // 🔹 Prevent overwriting company_name if it’s present in request
        unset($validated['company_name']);
    
        // 🔹 Update while keeping company_name intact
        $job->update(array_merge($validated, [
            'company_name' => $job->company_name,
        ]));
    
        return redirect()->route('admin.jobs.index')->with('success', 'Job updated successfully!');
    }
    
    
    public function destroy(PostedJob $job)
    {
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted successfully!');
    }

}
