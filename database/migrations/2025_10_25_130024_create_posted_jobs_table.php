<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posted_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('company_name');
            $table->string('job_title');
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->foreignId('industry_id')->nullable()->constrained('industries')->onDelete('set null');
            $table->enum('job_type', ['full_time', 'part_time', 'remote', 'internship', 'contract'])->default('full_time');
            $table->string('location')->nullable();
            $table->string('phone')->nullable();
            $table->string('salary_range')->nullable();
            $table->longText('job_description');
            $table->json('role_description')->nullable(); // responsibilities list
            $table->json('qualifications')->nullable();   // qualifications list
            $table->json('requirements')->nullable();     // extra requirements
            $table->date('deadline')->nullable();
            $table->boolean('featured')->default(false);
            $table->enum('status', ['active', 'closed', 'draft'])->default('active');
            $table->string('posted_by')->nullable(); // admin, employer, etc.
            $table->string('company_logo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posted_jobs');
    }
};
