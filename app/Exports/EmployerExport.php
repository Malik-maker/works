<?php

namespace App\Exports;

use App\Models\User;
use App\Models\PostedJob;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Http\Request;

class EmployerExport implements FromView
{
    protected $start_date;
    protected $end_date;

    public function __construct($start_date = null, $end_date = null)
    {
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    public function view(): View
    {
        $query = User::withCount('postedJobs')->where('role', 'employer');

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('created_at', [
                $this->start_date . ' 00:00:00',
                $this->end_date . ' 23:59:59'
            ]);
        }

        $employers = $query->orderBy('company_name', 'asc')->get();

        return view('admin.employers.excel', [
            'employers' => $employers,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date
        ]);
    }
}
