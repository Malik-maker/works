<?php

namespace App\Exports;

use App\Models\PostedJob;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SingleCompanyJobsExport implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize
{
    protected $companyId;
    protected $counter = 0;

    public function __construct($companyId)
    {
        $this->companyId = $companyId;
    }

    public function collection()
    {
        return PostedJob::where('employer_id', $this->companyId)
            ->latest()
            ->get(['job_title', 'job_type', 'location', 'salary_range', 'deadline', 'status']);
    }

    public function headings(): array
    {
        return [
            '#',
            'Job Title',
            'Type',
            'Location',
            'Salary Range',
            'Deadline',
            'Status',
        ];
    }

    public function map($job): array
    {
        return [
            ++$this->counter,
            $job->job_title,
            ucfirst($job->job_type),
            $job->location,
            $job->salary_range ?? 'N/A',
            $job->deadline ?? 'N/A',
            ucfirst($job->status ?? 'pending'),
        ];
    }

    public function title(): string
    {
        return 'Company Jobs';
    }
}
