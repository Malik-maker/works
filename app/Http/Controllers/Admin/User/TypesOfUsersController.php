<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersByRoleExport;
use Barryvdh\DomPDF\Facade\Pdf;

class TypesOfUsersController extends Controller
{
    /**
     * Display all user roles and their counts
     */
    public function index()
    {
        // Available roles in DB (we can also fetch distinct roles dynamically)
        $roles = ['job_uploader', 'accountant', 'course_uploader', 'job_seeker', 'employer'];

        $roleCounts = [];
        foreach ($roles as $role) {
            $roleCounts[$role] = User::where('role', $role)->count();
        }

        return view('admin.typesofusers.index', compact('roles', 'roleCounts'));
    }

    /**
     * Show all users under a specific role
     */
    public function showByRole(Request $request, $role)
    {
        // Ensure only allowed roles are accessed
        $validRoles = ['job_uploader', 'accountant', 'course_uploader', 'job_seeker', 'employer'];
        if (!in_array($role, $validRoles)) {
            abort(404);
        }

        $search = $request->input('search');
        $query = User::where('role', $role);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10);

        return view('admin.typesofusers.show', compact('users', 'role', 'search'));
    }

    public function exportByRole($role)
{
    $validRoles = ['job_uploader', 'accountant', 'course_uploader', 'job_seeker', 'employer'];

    if (!in_array($role, $validRoles)) {
        abort(404);
    }

    $fileName = ucfirst(str_replace('_', ' ', $role)) . '_Users_' . now()->format('Y_m_d') . '.xlsx';
    return Excel::download(new UsersByRoleExport($role), $fileName);
}

public function exportPdfByRole($role)
{
    $validRoles = ['job_uploader', 'accountant', 'course_uploader', 'job_seeker', 'employer'];

    if (!in_array($role, $validRoles)) {
        abort(404);
    }

    $users = \App\Models\User::where('role', $role)->get();
    $roleTitle = ucfirst(str_replace('_', ' ', $role));
    $date = now()->format('Y-m-d');

    $pdf = Pdf::loadView('admin.typesofusers.pdf', compact('users', 'roleTitle', 'date'))
              ->setPaper('a4', 'landscape');

    $fileName = $roleTitle . '_Users_' . now()->format('Y_m_d') . '.pdf';
    return $pdf->download($fileName);
}
}
