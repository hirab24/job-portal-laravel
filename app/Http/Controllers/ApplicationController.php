<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    // Apply for a job
   public function store(Request $request, Job $job)
{
    if (auth()->user()->role !== 'candidate') {
        abort(403, 'Only candidates can apply for jobs.');
    }

    $alreadyApplied = Application::where('job_id', $job->id)
        ->where('user_id', auth()->id())
        ->exists();

        if ($alreadyApplied) {
            return redirect()->back()->with('error', 'You have already applied for this job.');
        }

        Application::create([
            'job_id' => $job->id,
            'user_id' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Application submitted successfully!');
    }

    // Show candidate's own applications
    public function myApplications()
    {
        $applications = Application::with('job.company')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('applications.my', compact('applications'));
    }

    // Show all applicants for a specific job (for employer)
    public function jobApplicants(Job $job)
    {
        // Security check: only the job's owner (employer) can view this
        if ($job->company->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $applications = Application::with('user')
            ->where('job_id', $job->id)
            ->latest()
            ->get();

        return view('applications.applicants', compact('job', 'applications'));
    }

    // Update application status (accept/reject)
    public function updateStatus(Request $request, Application $application)
    {
        // Security check: only the job's owner (employer) can update this
        if ($application->job->company->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $application->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Application status updated.');
    }
}