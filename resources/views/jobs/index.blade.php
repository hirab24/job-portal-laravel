<x-app-layout>
    <style>
        .jobs-wrapper { max-width: 1000px; margin: 30px auto; padding: 0 15px; }

        .jobs-header { margin-bottom: 20px; }
        .jobs-header h1 { font-size: 26px; font-weight: 800; color: #1f2937; }
        .jobs-header p { color: #6b7280; font-size: 14px; margin-top: 4px; }

        .filter-bar {
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 22px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .filter-bar input, .filter-bar select {
            padding: 10px 14px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            flex: 1;
            min-width: 150px;
        }
        .filter-bar button {
            background: #4f46e5;
            color: #fff;
            border: none;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .filter-bar button:hover { background: #4338ca; }
        .filter-bar .clear-link {
            display: flex;
            align-items: center;
            font-size: 13px;
            color: #6b7280;
            text-decoration: none;
            padding: 0 6px;
        }

        .btn-post-job {
            background: #4f46e5;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }

        .job-card {
            background: #fff;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 16px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .job-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        .job-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
        }
        .job-title { font-size: 18px; font-weight: 700; color: #1f2937; margin-bottom: 4px; }
        .job-company { font-size: 14px; color: #4f46e5; font-weight: 600; }
        .job-location { font-size: 13px; color: #6b7280; margin-top: 2px; }

        .job-type-badge {
            background: #eef2ff;
            color: #4f46e5;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .job-card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            flex-wrap: wrap;
            gap: 10px;
        }
        .job-salary { font-size: 14px; font-weight: 700; color: #16a34a; }
        .job-links a {
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-left: 16px;
        }
        .job-links a.view { color: #4f46e5; }
        .job-links a.applicants { color: #0f172a; }

        .empty-state {
            background: #fff;
            border-radius: 14px;
            padding: 50px 20px;
            text-align: center;
            color: #6b7280;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }
    </style>

    <div class="jobs-wrapper">

        <div class="jobs-header">
            <h1>Available Jobs</h1>
            <p>{{ $jobs->count() }} job(s) found</p>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if (auth()->user()->role === 'employer')
            <a href="{{ route('jobs.create') }}" class="btn-post-job">+ Post New Job</a>
        @endif

        <form method="GET" action="{{ route('jobs.index') }}" class="filter-bar">
            <input type="text" name="search" placeholder="Search by job title..." value="{{ request('search') }}">
            <input type="text" name="category" placeholder="Category (e.g. IT)" value="{{ request('category') }}">
            <select name="job_type">
                <option value="">All Job Types</option>
                <option value="full-time" {{ request('job_type') === 'full-time' ? 'selected' : '' }}>Full-time</option>
                <option value="part-time" {{ request('job_type') === 'part-time' ? 'selected' : '' }}>Part-time</option>
                <option value="remote" {{ request('job_type') === 'remote' ? 'selected' : '' }}>Remote</option>
                <option value="contract" {{ request('job_type') === 'contract' ? 'selected' : '' }}>Contract</option>
            </select>
            <button type="submit">Search</button>
            @if (request('search') || request('category') || request('job_type'))
                <a href="{{ route('jobs.index') }}" class="clear-link">Clear ✕</a>
            @endif
        </form>

        @forelse ($jobs as $job)
            <div class="job-card">
                <div class="job-card-top">
                    <div>
                        <div class="job-title">{{ $job->title }}</div>
                        <div class="job-company">{{ $job->company->company_name ?? 'N/A' }}</div>
                        <div class="job-location">📍 {{ $job->location ?? 'Not specified' }}</div>
                    </div>
                    <div class="job-type-badge">{{ str_replace('-', ' ', $job->job_type) }}</div>
                </div>

                <div class="job-card-bottom">
                    <div class="job-salary">{{ $job->salary ? 'Rs. ' . $job->salary : 'Salary not disclosed' }}</div>
                    <div class="job-links">
    <a href="{{ route('jobs.show', $job->id) }}" class="view">View Details →</a>
    @if (auth()->user()->role === 'employer' && $job->company && $job->company->user_id === auth()->id())
        <a href="{{ route('applications.job', $job->id) }}" class="applicants">View Applicants →</a>
        <a href="{{ route('jobs.edit', $job->id) }}" class="applicants">Edit →</a>
        <form method="POST" action="{{ route('jobs.destroy', $job->id) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this job?');">
            @csrf
            @method('DELETE')
            <button type="submit" style="background:none; border:none; color:#dc2626; font-size:13px; font-weight:600; cursor:pointer; margin-left:16px;">Delete</button>
        </form>
    @endif
</div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <p>No jobs found matching your criteria.</p>
            </div>
        @endforelse

    </div>
</x-app-layout>