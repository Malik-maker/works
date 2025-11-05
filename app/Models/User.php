<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'company_name',
        'country',
        'website',
        'company_role',
        'company_logo',
        'gender',
        'date_of_birth',
        'nationality',
        'role_in_company',
        'industry',
        'location',
        'resume',
        'role',
        'bio',
        
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }



    public function applications()
{
    return $this->hasMany(JobApplication::class);
}

public function savedJobs()
{
    return $this->hasMany(SavedJob::class);


}

public function postedJobs()
{
    return $this->hasMany(PostedJob::class, 'employer_id');
}

public function jobApplications()
{
    return $this->hasMany(JobApplication::class);
}



// public function savedJobs()
// {
//     return $this->belongsToMany(PostedJob::class, 'saved_jobs')->withTimestamps();
// }

// public function applications()
// {
//     return $this->hasMany(JobApplication::class);
// }


//     public function savedJobs()
// {
//     return $this->belongsToMany(PostedJob::class, 'saved_jobs', 'user_id', 'posted_job_id')
//                 ->withTimestamps();
// }

// public function applications()
// {
//     return $this->hasMany(JobApplication::class, 'user_id');
// }


    // const ROLE_SUPERADMIN = 'superadmin';
    // const ROLE_ADMIN = 'admin';
    // const ROLE_ACCOUNTANT = 'accountant';
    // const ROLE_JOB_UPLOADER = 'job_uploader';
    // const ROLE_SKILL_UPLOADER = 'skill_uploader';
    // const ROLE_EMPLOYER = 'employer';
    // const ROLE_JOBSEEKER = 'jobseeker';
}
