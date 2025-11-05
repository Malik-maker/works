<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class JobSeekersExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Get all job seekers.
     */
    public function collection()
    {
        return User::where('role', 'job_seeker')->latest()->get();
    }

    /**
     * Define Excel column headers.
     */
    public function headings(): array
    {
        return [
            'ID',
            'Full Name',
            'Email',
            'Phone',
            'Gender',
            'Date of Birth',
            'Nationality',
            'Location',
            'Bio',
            'Created At',
        ];
    }

    /**
     * Map job seeker data to Excel columns.
     */
    public function map($jobseeker): array
    {
        return [
            $jobseeker->id,
            $jobseeker->name,
            $jobseeker->email,
            $jobseeker->phone,
            $jobseeker->gender,
            $jobseeker->date_of_birth,
            $jobseeker->nationality,
            $jobseeker->location,
            $jobseeker->bio ?? 'N/A',
            $jobseeker->created_at ? $jobseeker->created_at->format('Y-m-d') : '',
        ];
    }
}
