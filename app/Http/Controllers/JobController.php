<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Company;
use Illuminate\Http\Request;

class JobController extends Controller
{
    // Show all jobs (for candidates)
    public function index(Request $request)
{
    $query = Job::with('company')->latest();

    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('category')) {
        $query->where('category', 'like', '%' . $request->category . '%');
    }

    if ($request->filled('job_type')) {
        $query->where('job_type', $request->job_type);
    }

    $jobs = $query->get();

    return view('jobs.index', compact('jobs'));
}

    // Show form to post a new job (for employer)
    public function create()
    {
        return view('jobs.create');
    }

    // Save a new job
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'nullable|string',
            'location' => 'nullable|string',
            'salary' => 'nullable|string',
            'job_type' => 'required|in:full-time,part-time,remote,contract',
            'deadline' => 'nullable|date',
        ]);

        // Find the employer's company
        $company = Company::where('user_id', auth()->id())->first();

        if (!$company) {
            return redirect()->back()->with('error', 'Please complete your company profile first.');
        }

        Job::create([
            'company_id' => $company->id,
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'location' => $request->location,
            'salary' => $request->salary,
            'job_type' => $request->job_type,
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('jobs.index')->with('success', 'Job posted successfully!');
    }

    // Show a single job's details
    public function show(Job $job)
    {
        return view('jobs.show', compact('job'));
    }

    // Show form to edit a job
   public function edit(Job $job)
{
    if ($job->company->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    return view('jobs.edit', compact('job'));
}

    // Update a job
   public function update(Request $request, Job $job)
{
    if ($job->company->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'category' => 'nullable|string',
        'location' => 'nullable|string',
        'salary' => 'nullable|string',
        'job_type' => 'required|in:full-time,part-time,remote,contract',
        'deadline' => 'nullable|date',
    ]);

    $job->update($request->all());

    return redirect()->route('jobs.index')->with('success', 'Job updated successfully!');
}

    // Delete a job
    public function destroy(Job $job)
{
    if ($job->company->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    $job->delete();
    return redirect()->route('jobs.index')->with('success', 'Job deleted successfully!');
}
}