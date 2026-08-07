<x-app-layout>
    <style>
        .dash-wrapper { max-width: 1000px; margin: 30px auto; padding: 0 15px; }
        .dash-banner {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            border-radius: 14px;
            padding: 30px;
            color: #fff;
            margin-bottom: 25px;
        }
        .dash-banner h1 { font-size: 26px; margin-bottom: 6px; }
        .dash-banner p { opacity: 0.85; font-size: 14px; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            border-left: 5px solid #0f172a;
        }
        .stat-card.pending { border-left-color: #f59e0b; }
        .stat-card.accepted { border-left-color: #16a34a; }
        .stat-card .num { font-size: 30px; font-weight: 700; color: #1f2937; }
        .stat-card .label { font-size: 13px; color: #6b7280; margin-top: 4px; }
        .quick-links {
            display: flex;
            gap: 14px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .quick-link {
            flex: 1;
            min-width: 180px;
            background: #fff;
            border-radius: 12px;
            padding: 18px;
            text-decoration: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: transform 0.15s ease;
        }
        .quick-link:hover { transform: translateY(-3px); }
        .quick-link .icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            background: #f1f5f9;
            color: #0f172a;
        }
        .quick-link .text strong { display: block; color: #1f2937; font-size: 14px; }
        .quick-link .text span { font-size: 12px; color: #6b7280; }
        .section-title { font-size: 18px; font-weight: 700; margin-bottom: 14px; color: #1f2937; }
        .job-item {
            background: #fff;
            border-radius: 12px;
            padding: 16px 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .job-item h3 { font-size: 15px; font-weight: 600; color: #1f2937; }
        .job-item p { font-size: 13px; color: #6b7280; margin-top: 3px; }
        .job-item a {
            color: #0f172a;
            font-size: 13px;
            text-decoration: none;
            font-weight: 600;
        }
        .no-company-alert {
            background: #fef3c7;
            color: #92400e;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
        }
        .no-company-alert a { color: #92400e; font-weight: 700; text-decoration: underline; }
    </style>

    <div class="dash-wrapper">

        <div class="dash-banner">
            <h1>Welcome, {{ auth()->user()->name }} 👋</h1>
            <p>{{ $company->company_name ?? 'Complete your company profile to get started.' }}</p>
        </div>

        @if (!$company)
            <div class="no-company-alert">
                You haven't set up your company profile yet. <a href="{{ route('company.create') }}">Complete it now →</a>
            </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card">
                <div class="num">{{ $stats['total_jobs'] }}</div>
                <div class="label">Jobs Posted</div>
            </div>
            <div class="stat-card">
                <div class="num">{{ $stats['total_applicants'] }}</div>
                <div class="label">Total Applicants</div>
            </div>
            <div class="stat-card pending">
                <div class="num">{{ $stats['pending'] }}</div>
                <div class="label">Pending Review</div>
            </div>
            <div class="stat-card accepted">
                <div class="num">{{ $stats['accepted'] }}</div>
                <div class="label">Accepted</div>
            </div>
        </div>

        <div class="quick-links">
            <a href="{{ route('jobs.create') }}" class="quick-link">
                <div class="icon">➕</div>
                <div class="text"><strong>Post a Job</strong><span>Create a new listing</span></div>
            </a>
            <a href="{{ route('jobs.index') }}" class="quick-link">
                <div class="icon">📂</div>
                <div class="text"><strong>All Jobs</strong><span>View every listing</span></div>
            </a>
            @if ($company)
                <a href="{{ route('company.create') }}" class="quick-link">
                    <div class="icon">🏢</div>
                    <div class="text"><strong>Company Profile</strong><span>{{ $company->company_name }}</span></div>
                </a>
            @endif
        </div>

        <div class="section-title">Your Recent Job Posts</div>
        @forelse ($recentJobs as $job)
            <div class="job-item">
                <div>
                    <h3>{{ $job->title }}</h3>
                    <p>{{ $job->location }} — {{ ucfirst($job->job_type) }}</p>
                </div>
                <a href="{{ route('applications.job', $job->id) }}">View Applicants →</a>
            </div>
        @empty
            <p style="color:#6b7280;">You haven't posted any jobs yet.</p>
        @endforelse

    </div>
</x-app-layout>