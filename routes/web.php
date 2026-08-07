<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ResumeController;

use App\Models\Job;
use App\Models\Application;
use App\Models\Resume;
use App\Models\Company;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'employer') {
        $company = Company::where('user_id', $user->id)->first();
        $jobIds = Job::where('company_id', $company->id ?? 0)->pluck('id');

        $stats = [
            'total_jobs' => $jobIds->count(),
            'total_applicants' => Application::whereIn('job_id', $jobIds)->count(),
            'pending' => Application::whereIn('job_id', $jobIds)->where('status', 'pending')->count(),
            'accepted' => Application::whereIn('job_id', $jobIds)->where('status', 'accepted')->count(),
        ];

        $recentJobs = Job::where('company_id', $company->id ?? 0)->latest()->take(3)->get();

        return view('employer.dashboard', compact('company', 'stats', 'recentJobs'));
    }

    $stats = [
        'total_applications' => Application::where('user_id', $user->id)->count(),
        'pending' => Application::where('user_id', $user->id)->where('status', 'pending')->count(),
        'accepted' => Application::where('user_id', $user->id)->where('status', 'accepted')->count(),
        'rejected' => Application::where('user_id', $user->id)->where('status', 'rejected')->count(),
        'total_resumes' => Resume::where('user_id', $user->id)->count(),
    ];

    $recentJobs = Job::with('company')->latest()->take(3)->get();

    return view('candidate.dashboard', compact('stats', 'recentJobs'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // Employer-only routes (create/edit routes upar rakho, {job} se pehle)
    Route::middleware(['employer'])->group(function () {
        Route::get('/company/create', [CompanyController::class, 'create'])->name('company.create');
        Route::post('/company', [CompanyController::class, 'store'])->name('company.store');
        Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
        Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
        Route::get('/jobs/{job}/applicants', [ApplicationController::class, 'jobApplicants'])->name('applications.job');
        Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
    });

    // General routes for everyone logged in (candidate + employer) — {job} wildcard ab baad mein hai
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/my-applications', [ApplicationController::class, 'myApplications'])->name('applications.my');
    Route::resource('resumes', ResumeController::class)->except(['show', 'edit', 'update']);

});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';