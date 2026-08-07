<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use Illuminate\Http\Request;

class ResumeController extends Controller
{
    // Show all resumes of logged-in candidate
    public function index()
    {
        $resumes = Resume::where('user_id', auth()->id())->latest()->get();
        return view('resumes.index', compact('resumes'));
    }

    // Show form to create a new resume
    public function create()
    {
        return view('resumes.create');
    }

    // Save resume (builder form OR uploaded file)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'education' => 'nullable|string',
            'experience' => 'nullable|string',
            'skills' => 'nullable|string',
            'resume_file' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $filePath = null;

        if ($request->hasFile('resume_file')) {
            $filePath = $request->file('resume_file')->store('resumes', 'public');
        }

        Resume::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'summary' => $request->summary,
            'education' => $request->education,
            'experience' => $request->experience,
            'skills' => $request->skills,
            'resume_file' => $filePath,
        ]);

        return redirect()->route('resumes.index')->with('success', 'Resume saved successfully!');
    }

    // Delete a resume
    public function destroy(Resume $resume)
    {
        if ($resume->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $resume->delete();
        return redirect()->route('resumes.index')->with('success', 'Resume deleted.');
    }
}