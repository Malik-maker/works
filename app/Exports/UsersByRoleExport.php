<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersByRoleExport implements FromCollection, WithHeadings, WithMapping
{
    protected $role;

    public function __construct($role)
    {
        $this->role = $role;
    }

    /**
     * Get users by role
     */
    public function collection()
    {
        return User::where('role', $this->role)->get();
    }

    /**
     * Define the Excel headings
     */
    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Email',
            'Phone',
            'Company Name',
            'Country',
            'Website',
            'Role',
            'Created At',
        ];
    }

    /**
     * Map each row
     */
    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->phone,
            $user->company_name,
            $user->country,
            $user->website,
            $user->role,
            $user->created_at->format('Y-m-d'),
        ];
    }
}
