<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return User::where('role', 'employer')->select('id', 'company_name', 'name', 'email', 'phone', 'industry', 'location', 'country', 'website', 'company_role', 'created_at')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Company Name', 'Name', 'Email', 'Phone', 'Industry', 'Location', 'Country', 'Website', 'Company Role', 'Date Created'];
    }
}
