<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\EmployersExport;
use App\Exports\EmployerExport;


class AdminEmployerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = User::where('role', 'employer');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('industry', 'like', "%{$search}%");
            });
        }

        $employers = $query->latest()->paginate(10);

        return view('admin.employers.index', compact('employers', 'search'));
    }

    public function create()
    {
        return view('admin.employers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'industry' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'password' => [
                'required', 'string', 'min:8',
                'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[@$!%*?&]/',
                'confirmed',
            ],
            'country' => 'required|string|max:100',
            'website' => 'nullable|url|max:255',
            'company_role' => 'required|string|max:100',
            'company_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('company_logo')) {
            $path = $request->file('company_logo')->store('logos', 'public');
            $validated['company_logo'] = $path;
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'employer';

        User::create($validated);

        return redirect()->route('admin.employers.index')->with('success', 'Employer created successfully.');
    }

    public function edit($id)
    {
        $employer = User::where('role', 'employer')->findOrFail($id);
        return view('admin.employers.edit', compact('employer'));
    }

    public function update(Request $request, $id)
{
    $employer = User::where('role', 'employer')->findOrFail($id);

    // ✅ Remove password-related validation since admin won't edit passwords
    $validated = $request->validate([
        'company_name'  => 'required|string|max:255',
        'name'          => 'required|string|max:255',
        'email'         => 'required|string|email|unique:users,email,' . $employer->id,
        'phone'         => 'required|string|max:20',
        'industry'      => 'required|string|max:255',
        'location'      => 'required|string|max:255',
        'country'       => 'required|string|max:100',
        'website'       => 'nullable|url|max:255',
        'company_role'  => 'required|string|max:100',
        'company_logo'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // ✅ Handle logo upload (if updated)
    if ($request->hasFile('company_logo')) {
        $path = $request->file('company_logo')->store('logos', 'public');
        $validated['company_logo'] = $path;
    }

    // ✅ Ensure role remains employer (for safety)
    $validated['role'] = 'employer';

    $employer->update($validated);

    return redirect()
        ->route('admin.employers.index')
        ->with('success', 'Employer details updated successfully.');
}


    public function destroy($id)
    {
        $employer = User::where('role', 'employer')->findOrFail($id);
        $employer->delete();
        return back()->with('success', 'Employer deleted successfully.');
    }

    /** ---------- EXPORTS ---------- **/
    // use App\Exports\EmployersExport;
    // use Maatwebsite\Excel\Facades\Excel;
    
    public function exportExcel(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
    
        $fileName = 'Employers_' . now()->format('Y_m_d') . '.xlsx';
    
        return Excel::download(new EmployerExport($start_date, $end_date), $fileName);
    }
    

    public function exportPdf()
    {
        $employers = User::where('role', 'employer')->get();
        $pdf = Pdf::loadView('admin.employers.pdf', compact('employers'))->setPaper('a4', 'landscape');
        return $pdf->download('employers_' . now()->format('Y_m_d') . '.pdf');
    }

    public function downloadPdf($id)
{
    $employer = User::where('role', 'employer')->findOrFail($id);

    $pdf = Pdf::loadView('admin.employers.profile-pdf', compact('employer'))
              ->setPaper('a4', 'portrait');

    $fileName = 'Employer_Profile_' . $employer->company_name . '_' . now()->format('Ymd') . '.pdf';
    return $pdf->download($fileName);
}


    public function show($id)
{
    $employer = User::where('role', 'employer')->findOrFail($id);
    return view('admin.employers.show', compact('employer'));
}




public function exportExcelAll(Request $request)
{
    $start_date = $request->start_date;
    $end_date = $request->end_date;

    $fileName = 'Employers_' . now()->format('Y_m_d') . '.xlsx';

    return Excel::download(new EmployerExport($start_date, $end_date), $fileName);
}


}
