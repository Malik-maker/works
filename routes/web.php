<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\JobSeekerRegisterController;
use App\Http\Controllers\Auth\EmployerRegisterController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\EmployerJobPostingController;
use App\Http\Controllers\Admin\AdminJobPostingController;
use App\Http\Controllers\User\JobSeeker\JobseekerJobsController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\AboutUsPageController;
use App\Http\Controllers\JobVacanciesPageController ;
use App\Http\Controllers\JobCategoriesPageController ;
use App\Http\Controllers\Admin\User\AdminUserController;
use App\Http\Controllers\Admin\User\TypesOfUsersController;
use App\Http\Controllers\Admin\User\AdminEmployerController;
use App\Http\Controllers\Admin\User\AdminJobSeekerController;
use App\Http\Controllers\Admin\Jobs\AdminCompanyJobsController;

Route::prefix('admin/company-jobs')->name('admin.companyjobs.')->middleware(['auth'])->group(function () {
    Route::get('/', [AdminCompanyJobsController::class, 'index'])->name('index');
    Route::get('/{id}', [AdminCompanyJobsController::class, 'show'])->name('show');
    Route::get('/export/excel', [AdminCompanyJobsController::class, 'exportExcel'])->name('export.excel');
    Route::get('/export/pdf', [AdminCompanyJobsController::class, 'exportPDF'])->name('export.pdf');
    Route::get('/{id}/export/excel', [AdminCompanyJobsController::class, 'exportSingleExcel'])->name('single.export.excel');
    Route::get('/{id}/export/pdf', [AdminCompanyJobsController::class, 'exportSinglePDF'])->name('single.export.pdf');
});


Route::prefix('admin/jobseekers')->name('admin.jobseekers.')->middleware(['auth']) ->group(function () {
    
        Route::get('/jobseekers', [AdminJobSeekerController::class, 'index'])->name('index');
        Route::get('/create', [AdminJobSeekerController::class, 'create'])->name('create');
        Route::post('/', [AdminJobSeekerController::class, 'store'])->name('store');
        Route::get('/{id}', [AdminJobSeekerController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminJobSeekerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminJobSeekerController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminJobSeekerController::class, 'destroy'])->name('destroy');

        Route::get('/export/excel', [AdminJobSeekerController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [AdminJobSeekerController::class, 'exportPDF'])->name('export.pdf');
        Route::get('/export/pdf/{id}', [AdminJobSeekerController::class, 'exportSinglePDF'])->name('export.single.pdf');
    });




Route::prefix('admin/employers')->name('admin.employers.')->middleware(['auth'])->group(function () {
    Route::get('/employers', [AdminEmployerController::class, 'index'])->name('index');
    Route::get('/create', [AdminEmployerController::class, 'create'])->name('create');
    Route::post('/', [AdminEmployerController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [AdminEmployerController::class, 'edit'])->name('edit');
    Route::put('/{id}', [AdminEmployerController::class, 'update'])->name('update');
    Route::delete('/{id}', [AdminEmployerController::class, 'destroy'])->name('destroy');
    Route::get('/{id}', [AdminEmployerController::class, 'show'])->name('show');


    // Exports
    // Route::get('/export/excel', [AdminEmployerController::class, 'exportExcel'])->name('export.excel');
    // Route::get('/export/pdf', [AdminEmployerController::class, 'exportPdf'])->name('export.pdf');

// PDF Export for all employers
Route::get('/export/pdf', [AdminEmployerController::class, 'exportPdf'])->name('export.pdf');
// Excel Export
Route::get('/export/excel', [AdminEmployerController::class, 'exportExcel'])->name('export.excel');

// 🔽 New route for single employer profile PDF
Route::get('/pdf/{id}', [AdminEmployerController::class, 'downloadPdf'])->name('pdf');

// View single employer profile

});



Route::prefix('admin/users')->name('admin.typesofusers.')->middleware(['auth'])->group(function () {
    Route::get('/types', [TypesOfUsersController::class, 'index'])->name('index');
    Route::get('/types/{role}', [TypesOfUsersController::class, 'showByRole'])->name('show');
    Route::get('/types/{role}/export', [TypesOfUsersController::class, 'exportByRole'])
    ->name('export');
    Route::get('/types/{role}/export-pdf', [TypesOfUsersController::class, 'exportPdfByRole'])->name('export.pdf');

});


Route::prefix('admin/jobs')->name('admin.user.')->middleware(['auth'])->group(function () {
    Route::get('/users', [AdminUserController::class, 'index'])->name('index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('create');
    Route::post('/users/store', [AdminUserController::class, 'store'])->name('store');
    Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('show');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('edit');
    Route::post('/users/{id}/update', [AdminUserController::class, 'update'])->name('update');
    Route::delete('/users/{id}/delete', [AdminUserController::class, 'destroy'])->name('destroy');
});




Route::middleware(['auth', 'role:job_seeker'])
    ->prefix('jobseeker')
    ->name('jobseeker.')
    ->group(function () {
        Route::get('/jobs', [JobseekerJobsController::class, 'index'])->name('jobs.index');
        Route::get('/jobs/{id}', [JobseekerJobsController::class, 'show'])->name('jobs.show');

        Route::post('/jobs/{id}/save', [JobseekerJobsController::class, 'saveJob'])->name('jobs.save');
        Route::post('/jobs/{id}/apply', [JobseekerJobsController::class, 'apply'])->name('jobs.apply');

        // Route::post('/jobs/{id}/apply', [JobseekerJobsController::class, 'apply'])->name('jobs.apply');
        // Route::post('/jobs/{id}/save', [JobseekerJobsController::class, 'saveJob'])->name('jobs.save');
    
        Route::get('/saved-jobs', [JobseekerJobsController::class, 'savedJobs'])->name('jobs.saved');
        Route::get('/applied-jobs', [JobseekerJobsController::class, 'appliedJobs'])->name('jobs.applied');
    });



Route::get('/home', [HomepageController::class, 'index'])->name('homepage');
Route::get('/jobs/{id}', [HomepageController::class, 'show'])->name('jobs.show');
Route::get('/category/{id}', [HomePageController::class, 'showCategory'])->name('category.show');


Route::get('/aboutus', [AboutUsPageController::class, 'index'])->name('aboutus'); 

Route::get('/', [JobVacanciesPageController::class, 'index'])->name('jobvacancies');
Route::get('/jobs/{id}', [JobVacanciesPageController::class, 'show'])->name('jobs.show');
Route::get('/category/{id}', [JobVacanciesPageController::class,'showCategory'])->name('category.show');

Route::get('/jobcategories', [JobCategoriesPageController::class, 'index'])->name('jobcategories');
Route::get('/jobs/{id}', [JobCategoriesPageController::class, 'show'])->name('jobs.show');
Route::get('/category/{id}', [JobCategoriesPageController::class,'showCategory'])->name('category.show');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:superadmin,job_uploader,accountant,course_uploader'])->group(function () {
    // Route::get('/admin/dashboard', function () { return view('admin.dashboard');})->name('admin.dashboard');
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});


// Roles Rouing
Route::middleware(['auth','role:user,job_seeker,employer'])->group(function () {
    // Route::get('/user/dashboard', function () {  return view('user.dashboard'); })->name('user.dashboard');
    Route::get('/user/dashboard', [ UserDashboardController ::class, 'index'])->name('user.dashboard');
  
   
});

// EmployerJobPostingController
// Route::middleware(['auth', 'role:employer'])->group(function () {
//     // Route::post('/employer/jobs', [EmployerJobPostingController::class, 'index'])->name('employer.jobs');
//     Route::get('/employer/jobs/create', [EmployerJobPostingController::class, 'create'])->name('employer.jobs.create');
//     Route::post('/employer/jobs', [EmployerJobPostingController::class, 'store'])->name('employer.jobs.store');

// });
Route::middleware(['auth','role:employer'])->prefix('employer/jobs')->name('employer.jobs.')->group(function () {
    Route::get('/', [EmployerJobPostingController::class, 'index'])->name('index');
    Route::get('/create', [EmployerJobPostingController::class, 'create'])->name('create'); // you already have this
    Route::post('/', [EmployerJobPostingController::class, 'store'])->name('store');        // you already have this
    Route::get('/{id}/edit', [EmployerJobPostingController::class, 'edit'])->name('edit');
    Route::put('/{id}', [EmployerJobPostingController::class, 'update'])->name('update');
    Route::delete('/{id}', [EmployerJobPostingController::class, 'destroy'])->name('destroy');
    Route::get('/jobs/{id}/applicants', [EmployerJobPostingController::class, 'applicants'])->name('applicants');
    Route::get('/applicants', [EmployerJobPostingController::class, 'applicantsIndex'])
    ->name('applicants.index');
    
        // per-job applicants page (keeps existing)
        Route::get('/jobs/{id}/applicants', [EmployerJobPostingController::class, 'applicants'])
             ->name('applicants');
});




Route::prefix('admin/jobs')->name('admin.jobs.')->middleware(['auth'])->group(function () {
    Route::get('/', [AdminJobPostingController::class, 'index'])->name('index');
    Route::get('/create', [AdminJobPostingController::class, 'create'])->name('create');
    Route::post('/', [AdminJobPostingController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [AdminJobPostingController::class, 'edit'])->name('edit');
    Route::put('/{id}', [AdminJobPostingController::class, 'update'])->name('update');
    // ✅ FIXED ROUTE
Route::delete('/{job}', [AdminJobPostingController::class, 'destroy'])->name('destroy');


});



// '/ads/{ad}/edit'
// Job Seeker Registration
Route::get('/register/job-seeker', [JobSeekerRegisterController::class, 'showRegistrationForm'])->name('register.jobseeker');
Route::post('/register/job-seeker', [JobSeekerRegisterController::class, 'register'])->name('register.jobseeker.submit');

// Employer Registration
Route::get('/register/employer', [EmployerRegisterController::class, 'showRegistrationForm'])->name('register.employer');
Route::post('/register/employer', [EmployerRegisterController::class, 'register'])->name('register.employer.submit');

require __DIR__.'/auth.php';
