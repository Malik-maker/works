<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PostedJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'employer_id',
        'company_name',
        'email',
        'phone',
        'job_title',
        'category_id',
        'industry_id',
        'job_type',
        'location',
        'salary_range',
        'job_description',
        'role_description',
        'qualifications',
        'requirements',
        'deadline',
        'featured',
        'status',
        'posted_by',
        'company_logo',
        'contact_email',
    ];

    protected $casts = [
        'role_description' => 'array',
        'qualifications' => 'array',
        'requirements' => 'array',
    ];

    // relationship
    public function employer()
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

      
    public function applications()
   {
    return $this->hasMany(JobApplication::class, 'posted_job_id');
   }

    // public function category()
    // {
    //     return $this->belongsTo(Category::class);
    // }

    public function industry()
    {
        return $this->belongsTo(Industry::class);
    }

    // dynamic field: show "Posted X ago"
    public function getPostedTimeAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }
    

    public function category()
{
    return $this->belongsTo(Category::class, 'category_id');
}






}
