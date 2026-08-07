<x-app-layout>
    <style>
        .dash-wrapper { max-width: 1000px; margin: 30px auto; padding: 0 15px; }
        .dash-banner {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 14px;
            padding: 30px;
            color: #fff;
            margin-bottom: 25px;
        }
        .dash-banner h1 { font-size: 26px; margin-bottom: 6px; }
        .dash-banner p { opacity: 0.9; font-size: 14px; }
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
            border-left: 5px solid #4f46e5;
        }
        .stat-card.pending { border-left-color: #f59e0b; }
        .stat-card.accepted { border-left-color: #16a34a; }
        .stat-card.rejected { border-left-color: #dc2626; }
        .stat-card.resumes { border-left-color: #0891b2; }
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
            background: #eef2ff;
            color: #4f46e5;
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
            color: #4f46e5;
            font-size: 13px;
            text-decoration: none;
            font-weight: 600;
        }
    </style>

    <div class="dash-wrapper">

        <div class="dash-banner">
            <h1>Welcome back, {{ auth()->user()->name }} 👋</h1>
            <p>Here's a quick look at your job search progress.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="num">{{ $stats['total_applications'] }}</div>
                <div class="label">Total Applications</div>
            </div>
            <div class="stat-card pending">
                <div class="num">{{ $stats['pending'] }}</div>
                <div class="label">Pending</div>
            </div>
            <div class="stat-card accepted">
                <div class="num">{{ $stats['accepted'] }}</div>
                <div class="label">Accepted</div>
            </div>
            <div class="stat-card rejected">
                <div class="num">{{ $stats['rejected'] }}</div>
                <div class="label">Rejected</div>
            </div>
            <div class="stat-card resumes">
                <div class="num">{{ $stats['total_resumes'] }}</div>
                <div class="label">Resumes Saved</div>
            </div>
        </div>

        <div class="quick-links">
            <a href="{{ route('jobs.index') }}" class="quick-link">
                <div class="icon">🔍</div>
                <div class="text"><strong>Browse Jobs</strong><span>Find your next opportunity</span></div>
            </a>
            <a href="{{ route('resumes.index') }}" class="quick-link">
                <div class="icon">📄</div>
                <div class="text"><strong>My Resumes</strong><span>Manage your resumes</span></div>
            </a>
            <a href="{{ route('applications.my') }}" class="quick-link">
                <div class="icon">📋</div>
                <div class="text"><strong>My Applications</strong><span>Track your progress</span></div>
            </a>
        </div>

        <div class="section-title">Recently Posted Jobs</div>
        @forelse ($recentJobs as $job)
            <div class="job-item">
                <div>
                    <h3>{{ $job->title }}</h3>
                    <p>{{ $job->company->company_name ?? 'N/A' }} — {{ $job->location }}</p>
                </div>
                <a href="{{ route('jobs.show', $job->id) }}">View →</a>
            </div>
        @empty
            <p style="color:#6b7280;">No jobs posted yet.</p>
        @endforelse

    </div>
</x-app-layout>