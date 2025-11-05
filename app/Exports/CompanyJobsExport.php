<?php

namespace App\Exports;

use App\Models\User;
use App\Models\PostedJob;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CompanyJobsExport implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize
{
    protected $counter = 0;

    public function collection()
    {
        // Fetch all employers
        $companies = User::where('role', 'employer')
            ->withCount('postedJobs')
            ->get();

        // Get admin/system jobs (no employer_id)
        $systemJobsCount = PostedJob::whereNull('employer_id')->count();

        // Attach pseudo-company for admin/system jobs
        if ($systemJobsCount > 0) {
            $companies->push((object)[
                'company_name' => 'Admin / System Posted Jobs',
                'email' => 'admin@system.com',
                'phone' => '-',
                'industry' => '-',
                'posted_jobs_count' => $systemJobsCount,
            ]);
        }

        return $companies;
    }

    public function headings(): array
    {
        return [
            '#',
            'Company Name',
            'Email',
            'Phone',
            'Industry',
            'Total Jobs',
        ];
    }

    public function map($company): array
    {
        return [
            ++$this->counter,
            $company->company_name,
            $company->email,
            $company->phone,
            $company->industry,
            $company->posted_jobs_count,
        ];
    }

    public function title(): string
    {
        return 'Companies with Jobs';
    }
}
