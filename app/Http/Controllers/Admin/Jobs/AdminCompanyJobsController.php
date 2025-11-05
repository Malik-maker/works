<?php

namespace App\Http\Controllers\Admin\Jobs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PostedJob;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CompanyJobsExport;
use App\Exports\SingleCompanyJobsExport;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminCompanyJobsController extends Controller
{
    /**
     * Display a listing of companies (employers) with job counts.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
    
        // Fetch employers with job counts
        $query = User::where('role', 'employer')
            ->withCount('postedJobs');
    
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('industry', 'like', "%{$search}%");
            });
        }
    
        $companies = $query->latest()->paginate(10);
    
        // Count jobs posted directly by admin (no employer_id)
        $adminJobCount = \App\Models\PostedJob::whereNull('employer_id')->count();
    
        // Create a "virtual company" object for admin-posted jobs
        if ($adminJobCount > 0) {
            $adminCompany = new \stdClass();
            $adminCompany->id = 0; // 0 to indicate system/admin
            $adminCompany->company_name = 'Admin / System Posted Jobs';
            $adminCompany->email = 'admin@system.com';
            $adminCompany->phone = '-';
            $adminCompany->industry = '-';
            $adminCompany->location = 'System';
            $adminCompany->posted_jobs_count = $adminJobCount;
            $adminCompany->created_at = now();
    
            // Append this to paginated items
            $companies->getCollection()->push($adminCompany);
        }
    
        return view('admin.companyjobs.index', compact('companies', 'search'));
    }
    

    /**
     * Show all jobs under a specific company.
     */
   /**
 * Show all jobs under a specific company.
 */
public function show($id)
{
    if ($id == 0) {
        // Handle admin/system-posted jobs (no employer_id)
        $company = (object)[
            'id' => 0,
            'company_name' => 'Admin / System Posted Jobs',
            'email' => 'admin@system.com',
            'phone' => '-',
            'industry' => '-',
            'location' => 'System',
            'created_at' => now(),
        ];

        $jobs = PostedJob::whereNull('employer_id')
            ->latest()
            ->paginate(10);
    } else {
        // Regular employer with employer_id
        $company = User::where('role', 'employer')->findOrFail($id);

        $jobs = PostedJob::where('employer_id', $company->id)
            ->latest()
            ->paginate(10);
    }

    return view('admin.companyjobs.show', compact('company', 'jobs'));
}


    /**
     * Export all companies with job count to Excel.
     */
   /**
 * Export all companies with job counts to Excel.
 */
public function exportExcel()
{
    return Excel::download(new CompanyJobsExport, 'companies_with_jobs.xlsx');
}

/**
 * Export all companies (including system jobs) with job counts to PDF.
 */
public function exportPDF()
{
    $companies = User::where('role', 'employer')
        ->withCount('postedJobs')
        ->get();

    // Add virtual "System / Admin Posted Jobs" entry
    $systemJobsCount = PostedJob::whereNull('employer_id')->count();
    if ($systemJobsCount > 0) {
        $companies->push((object)[
            'id' => 0,
            'company_name' => 'Admin / System Posted Jobs',
            'email' => 'admin@system.com',
            'phone' => '-',
            'industry' => '-',
            'posted_jobs_count' => $systemJobsCount,
            'location' => 'System',
            'created_at' => now(),
        ]);
    }

    $pdf = Pdf::loadView('admin.companyjobs.exports.all', compact('companies'));
    return $pdf->download('companies_with_jobs.pdf');
}

/**
 * Export single company's jobs to Excel.
 */
public function exportSingleExcel($id)
{
    if ($id == 0) {
        // System/Admin jobs
        return Excel::download(new SingleCompanyJobsExport(null), 'admin_system_jobs.xlsx');
    }

    $company = User::findOrFail($id);
    return Excel::download(new SingleCompanyJobsExport($company->id), $company->company_name . '_jobs.xlsx');
}

/**
 * Export single company's jobs to PDF.
 */
public function exportSinglePDF($id)
{
    if ($id == 0) {
        // Handle admin/system jobs
        $company = (object)[
            'id' => 0,
            'company_name' => 'Admin / System Posted Jobs',
            'email' => 'admin@system.com',
            'phone' => '-',
            'industry' => '-',
            'location' => 'System',
            'created_at' => now(),
        ];

        $jobs = PostedJob::whereNull('employer_id')->get();
        $pdf = Pdf::loadView('admin.companyjobs.exports.single', compact('company', 'jobs'));
        return $pdf->download('admin_system_jobs.pdf');
    }

    // Regular employer
    $company = User::findOrFail($id);
    $jobs = PostedJob::where('employer_id', $company->id)->get();

    $pdf = Pdf::loadView('admin.companyjobs.exports.single', compact('company', 'jobs'));
    return $pdf->download($company->company_name . '_jobs.pdf');
}

}
