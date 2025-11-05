<?php

namespace App\Http\Controllers\User\JobSeeker;

use App\Http\Controllers\Controller;
use App\Models\PostedJob;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\JobApplication;
use App\Models\SavedJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobApplicationMail;
use App\Mail\JobApplicationNotification;
use Illuminate\Support\Str;




class JobseekerJobsController extends Controller
{
    /**
     * Display a listing of jobs (supports filtering).
     */
    public function index(Request $request)
    {
        $query = PostedJob::where('status', 'active')->with(['employer', 'category', 'industry']);

        // Filter: Keyword (job title or company name)
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('job_title', 'like', "%{$keyword}%")
                    ->orWhere('company_name', 'like', "%{$keyword}%");
            });
        }

        // Filter: Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter: Location
        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        // Filter: Job Type
        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        // Filter: Deadline (before or equal to)
        if ($request->filled('deadline')) {
            $query->whereDate('deadline', '<=', $request->deadline);
        }

        $jobs = $query->latest()->paginate(10);

        $categories = Category::orderBy('name')->get();
           // Fetch categories with job count
           $categorie = Category::withCount('postedJobs')->get();

        $savedJobs = SavedJob::with('job')->where('user_id', Auth::id())->latest()->paginate(5);

        return view('user.jobseeker.jobs.index', [ 'jobs' => $jobs,  'categories' => $categories, 'filters' => $request->only(['keyword', 'category_id', 'location', 'job_type', 'deadline']),
        ], compact('savedJobs'));
    }

    /**
     * Display detailed view of a specific job.
     */
    public function show($id)
    {
        $job = PostedJob::with(['employer', 'category', 'industry'])->findOrFail($id);
        return view('user.jobseeker.jobs.show', compact('job'));
    }
    /**
     * Save job to favorites (optional).
     */
    // public function saveJob(Request $request, $jobId)
    // {
    //     $user = auth()->user();

    //     if ($user->savedJobs()->where('posted_job_id', $jobId)->exists()) {
    //         return back()->with('info', 'You have already saved this job.');
    //     }

    //     $user->savedJobs()->attach($jobId);

    //     return back()->with('success', 'Job saved successfully.');
    // }

    /**
     * Apply for a job (optional).
     */
    // public function apply(Request $request, $jobId)
    // {
    //     $user = auth()->user();
    //     $job = PostedJob::findOrFail($jobId);

    //     if ($user->applications()->where('posted_job_id', $job->id)->exists()) {
    //         return back()->with('info', 'You have already applied for this job.');
    //     }

    //     $user->applications()->create([
    //         'posted_job_id' => $job->id,
    //         'applied_at' => now(),
    //     ]);

    //     return back()->with('success', 'You have successfully applied for this job.');
    // }

    /**
 * Apply for a job
 */
public function apply(Request $request, $id)
{
    $user = Auth::user();
    $job = PostedJob::findOrFail($id);

    $request->validate([
        'message' => 'nullable|string|max:2000',
        'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
    ]);

    // Prevent duplicate applications
    if (JobApplication::where('user_id', $user->id)
        ->where('posted_job_id', $job->id)
        ->exists()) {
        return back()->with('error', 'You have already applied for this job.');
    }

    // Handle resume logic
    $resumePath = $user->resume;

    if ($request->hasFile('resume')) {
        // ✅ Custom file name (e.g., john-doe-resume.pdf)
        $file = $request->file('resume');
        $fileName = Str::slug($user->name) . '-resume.' . $file->getClientOriginalExtension();

        // Save with custom name
        $resumePath = $file->storeAs('resumes', $fileName, 'public');

        $user->update(['resume' => $resumePath]);
    } elseif (!$resumePath) {
        return back()->withErrors(['resume' => 'Please upload your resume to apply for this job.']);
    }

    // Save application
    JobApplication::create([
        'user_id' => $user->id,
        'posted_job_id' => $job->id,
        'applied_at' => now(),
    ]);

    // Determine recipient (Hybrid)
    $recipient = $job->employer_id
        ? optional($job->employer)->email
        : ($job->email ?: 'jobs@yourplatform.com');

    // Prepare email
    $messageBody = $request->input('message', null);

    // Send email
    \Mail::send('emails.job_application', [
        'applicant' => $user,
        'job' => $job,
        'messageBody' => $messageBody,
    ], function ($mail) use ($user, $job, $recipient, $resumePath) {
        $mail->to($recipient)
            ->subject("New Job Application for {$job->job_title}");

        if ($resumePath && file_exists(storage_path('app/public/' . $resumePath))) {
            // ✅ Attach resume using applicant’s name
            $mail->attach(storage_path('app/public/' . $resumePath), [
                'as' => ucfirst(Str::slug($user->name, '_')) . '_Resume.' . pathinfo($resumePath, PATHINFO_EXTENSION),
                'mime' => mime_content_type(storage_path('app/public/' . $resumePath)),
            ]);
        }
    });

    return back()->with('success', 'Application submitted successfully!');
}



/**
 * Save a job for later
 */
public function saveJob($jobId)
{
    $user = Auth::user();

    if (SavedJob::where('user_id', $user->id)->where('posted_job_id', $jobId)->exists()) {
        return back()->with('info', 'You have already saved this job.');
    }

    SavedJob::create([
        'user_id' => $user->id,
        'posted_job_id' => $jobId,
    ]);

    return back()->with('success', 'Job saved successfully.');
}

/**
 * List saved jobs
 */
public function savedJobs()
{
    $savedJobs = SavedJob::with('Job')->where('user_id', Auth::id())->latest()->paginate(10);
    return view('user.jobseeker.jobs.saved', compact('savedJobs'));
}

/**
 * List applied jobs
 */
public function appliedJobs()
{
    $applications = JobApplication::with('job')->where('user_id', Auth::id())->latest()->paginate(10);
    return view('user.jobseeker.jobs.applications', compact('applications'));
}
}

