<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'posted_job_id',
        'applied_at',
    ];

    public function job()
    {
        return $this->belongsTo(PostedJob::class, 'posted_job_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
