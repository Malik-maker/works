<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PostedJob;
use App\Models\Category;
use App\Models\Industry;
use Illuminate\Support\Facades\Auth;
use App\Models\JobApplication;


class EmployerJobPostingController extends Controller
{


// List only this employer's jobs
public function index(Request $request)
{
    $user = Auth::user();

    $query = PostedJob::with(['category','industry'])
        ->where('employer_id', $user->id)
        ->latest();

    // optional quick search/filter
    if ($request->filled('q')) {
        $q = $request->q;
        $query->where(function($sub) use ($q) {
            $sub->where('job_title', 'like', "%{$q}%")
                ->orWhere('company_name', 'like', "%{$q}%")
                ->orWhere('location', 'like', "%{$q}%");
        });
    }

    // filter by status or job_type if present
    if ($request->filled('job_type')) {
        $query->where('job_type', $request->job_type);
    }
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $jobs = $query->paginate(10)->withQueryString();

    return view('user.employer.jobs.index', compact('jobs'));
}

public function create()
{
    $categories = Category::all();
    $industries = Industry::all();
    return view('user.employer.jobs.create', compact('categories', 'industries'));
}

// Store job posting
public function store(Request $request)
{
    $request->validate([
        'job_title' => 'required|string|max:255',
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
    ]);

    $user = Auth::user();

    PostedJob::create([
        'employer_id' => $user->id,
        'company_name' => $user->company_name ?? 'Unknown Company',
        'company_logo' => $user->company_logo ?? null,
        'email' => $user->email ?? null,   // ✅ auto-fetch employer email
        'phone' => $user->phone ?? null,   // ✅ auto-fetch employer phone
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
        'posted_by' => 'employer',
    ]);

    return redirect()->route('employer.jobs.index')
        ->with('success', 'Job posted successfully.');
}


public function edit($id)
{
    $job = PostedJob::findOrFail($id);
    if ($job->employer_id !== Auth::id()) {
        abort(403);
    }

    $categories = Category::all();
    $industries = Industry::all();

    // ✅ Pass employer info (for readonly display)
    $employer = Auth::user();

    return view('user.employer.jobs.edit', compact('job','categories','industries','employer'));
}

// ✅ Update job (only owner)
public function update(Request $request, $id)
{
    $job = PostedJob::findOrFail($id);
    if ($job->employer_id !== Auth::id()) {
        abort(403);
    }

    $validated = $request->validate([
        'job_title' => 'required|string|max:255',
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
        'status' => 'nullable|in:active,closed,draft',
    ]);

    // ✅ Clean and encode arrays
    $validated['role_description'] = !empty($request->role_description)
        ? json_encode(array_filter($request->role_description))
        : json_encode([]);

    $validated['qualifications'] = !empty($request->qualifications)
        ? json_encode(array_filter($request->qualifications))
        : json_encode([]);

    $validated['requirements'] = !empty($request->requirements)
        ? json_encode(array_filter($request->requirements))
        : json_encode([]);

    // ✅ Automatically sync email & phone from employer
    $employer = Auth::user();
    $validated['email'] = $employer->email;
    $validated['phone'] = $employer->phone;

    $job->update($validated);

    return redirect()
        ->route('employer.jobs.index')
        ->with('success', 'Job updated successfully.');
}

     // delete job (only owner)
     public function destroy($id)
     {
         $job = PostedJob::findOrFail($id);
         if ($job->employer_id !== Auth::id()) {
             abort(403);
         }
 
         $job->delete();
 
         return redirect()->route('employer.jobs.index')->with('success', 'Job deleted.');
     }

     public function applicants($jobId)
{
    $job = PostedJob::with(['applications.user'])->findOrFail($jobId);

    // Authorize: ensure the employer owns the job
    if ($job->employer_id !== auth()->id()) {
        abort(403, 'Unauthorized');
    }

    return view('user.employer.jobs.applicants', compact('job'));
}

public function applicantsIndex()
{
    // get all jobs belonging to this employer with application counts
    $jobs = PostedJob::where('employer_id', Auth::id())
        ->withCount('applications')
        ->orderByDesc('created_at')
        ->get();

    return view('user.employer.jobs.applied_index', compact('jobs'));
}



}



