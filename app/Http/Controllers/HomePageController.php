<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostedJob;
use App\Models\Category;

class HomePageController extends Controller
{
    // public function index(Request $request)
    // {
    //     $query = PostedJob::query();

    //     // Filter logic
    //     if ($request->filled('keyword')) {
    //         $query->where(function ($q) use ($request) {
    //             $q->where('job_title', 'like', '%' . $request->keyword . '%')
    //               ->orWhere('company_name', 'like', '%' . $request->keyword . '%');
    //         });
    //     }

    //     if ($request->filled('category')) {
    //         $query->where('category_id', $request->category);
    //     }

    //     if ($request->filled('location')) {
    //         $query->where('location', $request->location);
    //     }

    //     if ($request->filled('job_type')) {
    //         $query->where('job_type', $request->job_type);
    //     }

    //     if ($request->filled('deadline')) {
    //         $query->whereDate('deadline', '<=', $request->deadline);
    //     }

    //     $jobs = $query->latest()->paginate(6);
   

    //     return view('welcome', [
    //         'jobs' => $jobs,
    //         'filters' => $request->only(['keyword', 'category', 'location', 'job_type', 'deadline']),
    //     ]);
    // }

    public function index(Request $request)
    {
        $query = PostedJob::query();

        // Filter logic
        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('job_title', 'like', '%' . $request->keyword . '%')
                  ->orWhere('company_name', 'like', '%' . $request->keyword . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        if ($request->filled('deadline')) {
            $query->whereDate('deadline', '<=', $request->deadline);
        }

        $jobs = $query->latest()->paginate(6);

        // --- ADDED: fetch categories with job counts (preserves everything above) ---
        // uses the relationship name 'postedJobs' on Category model (see note below)
        // $categories = Category::withCount('postedJobs')->orderBy('name')->get();
        $categories = Category::withCount('postedJobs')->orderBy('name')->paginate(12);

        return view('welcome', [
            'jobs' => $jobs,
            'filters' => $request->only(['keyword', 'category', 'location', 'job_type', 'deadline']),
            'categories' => $categories, // added to view data
        ]);
    }


    public function show($id)
    {
        $job = PostedJob::with(['employer', 'category', 'industry'])->findOrFail($id);
        return view('jobs_details', compact('job'));
    }

    public function showCategory($id)
    {
        $category = Category::findOrFail($id);

        // get jobs for this category, paginated
        $jobs = PostedJob::where('category_id', $id)->latest()->paginate(10);

        return view('category_jobs', compact('category', 'jobs'));
    }
}
