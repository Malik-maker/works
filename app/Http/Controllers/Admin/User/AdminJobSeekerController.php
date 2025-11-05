<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\JobSeekersExport;
use PDF;

class AdminJobSeekerController extends Controller
{
    // ✅ INDEX (list all job seekers)
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = User::where('role', 'job_seeker');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('nationality', 'like', "%{$search}%");
            });
        }

        $jobseekers = $query->latest()->paginate(10);

        return view('admin.jobseekers.index', compact('jobseekers', 'search'));
    }

    // ✅ CREATE
    public function create()
    {
        return view('admin.jobseekers.create');
    }

    // ✅ STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'location' => 'required|string|max:255',
            'bio' => 'nullable|string|max:500',
            'gender' => 'required|in:Male,Female,Other',
            'date_of_birth' => 'required|date',
            'nationality' => 'required|string|max:100',
            'resume' => 'nullable|mimes:pdf,doc,docx|max:2048',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*?&]/',
                'confirmed'
            ],
        ]);

        if ($request->hasFile('resume')) {
            $path = $request->file('resume')->store('resumes', 'public');
            $validated['resume'] = $path;
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'job_seeker';

        User::create($validated);

        return redirect()->route('admin.jobseekers.index')->with('success', 'Job seeker added successfully.');
    }

    // ✅ SHOW PROFILE
    public function show($id)
    {
        $jobseeker = User::where('role', 'job_seeker')->findOrFail($id);
        return view('admin.jobseekers.show', compact('jobseeker'));
    }

    // ✅ EDIT
    public function edit($id)
    {
        $jobseeker = User::where('role', 'job_seeker')->findOrFail($id);
        return view('admin.jobseekers.edit', compact('jobseeker'));
    }

    // ✅ UPDATE
    public function update(Request $request, $id)
    {
        $jobseeker = User::where('role', 'job_seeker')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email,' . $jobseeker->id,
            'phone' => 'required|string|max:20',
            'location' => 'required|string|max:255',
            'bio' => 'nullable|string|max:500',
            'gender' => 'required|in:Male,Female,Other',
            'date_of_birth' => 'required|date',
            'nationality' => 'required|string|max:100',
            'resume' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('resume')) {
            if ($jobseeker->resume && Storage::disk('public')->exists($jobseeker->resume)) {
                Storage::disk('public')->delete($jobseeker->resume);
            }
            $validated['resume'] = $request->file('resume')->store('resumes', 'public');
        }

        $jobseeker->update($validated);

        return redirect()->route('admin.jobseekers.index')->with('success', 'Job seeker updated successfully.');
    }

    // ✅ DELETE
    public function destroy($id)
    {
        $jobseeker = User::where('role', 'job_seeker')->findOrFail($id);
        if ($jobseeker->resume && Storage::disk('public')->exists($jobseeker->resume)) {
            Storage::disk('public')->delete($jobseeker->resume);
        }
        $jobseeker->delete();

        return back()->with('success', 'Job seeker deleted successfully.');
    }

    // ✅ EXPORT EXCEL (all)
    public function exportExcel()
    {
        $data = User::where('role', 'job_seeker')->get();
        $filename = 'jobseekers_' . now()->format('Y_m_d_H_i_s') . '.xlsx';

        return Excel::download(new \App\Exports\JobSeekersExport($data), $filename);
    }

//     public function exportExcel()
// {
//     return Excel::download(new JobSeekersExport, 'job_seekers.xlsx');
// }


    // ✅ EXPORT PDF (all)
    public function exportPDF()
    {
        $jobseekers = User::where('role', 'job_seeker')->get();
        $pdf = PDF::loadView('admin.jobseekers.pdf', compact('jobseekers'));
        return $pdf->download('jobseekers_' . now()->format('Y_m_d_H_i_s') . '.pdf');
    }

    // ✅ EXPORT SINGLE PROFILE PDF
    public function exportSinglePDF($id)
    {
        $jobseeker = User::where('role', 'job_seeker')->findOrFail($id);
        $pdf = PDF::loadView('admin.jobseekers.single_pdf', compact('jobseeker'));
        return $pdf->download('jobseeker_' . $jobseeker->id . '.pdf');
    }
}
