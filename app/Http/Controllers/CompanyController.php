<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function create()
    {
        return view('company.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'website' => 'nullable|string',
        ]);

        Company::create([
            'user_id' => auth()->id(),
            'company_name' => $request->company_name,
            'description' => $request->description,
            'address' => $request->address,
            'website' => $request->website,
        ]);

        return redirect()->route('jobs.create')->with('success', 'Company profile created! Now you can post a job.');
    }
}