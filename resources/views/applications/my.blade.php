<x-app-layout>
    <style>
        .apps-wrapper { max-width: 800px; margin: 30px auto; padding: 0 15px; }

        .apps-header { margin-bottom: 22px; }
        .apps-header h1 { font-size: 26px; font-weight: 800; color: #1f2937; }
        .apps-header p { color: #6b7280; font-size: 14px; margin-top: 4px; }

        .app-card {
            background: #fff;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }
        .app-info h2 {
            font-size: 17px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 4px;
        }
        .app-info p {
            font-size: 13px;
            color: #6b7280;
        }
        .app-info .view-link {
            display: inline-block;
            margin-top: 8px;
            font-size: 13px;
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }

        .status-badge {
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-accepted { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }

        .empty-state {
            background: #fff;
            border-radius: 14px;
            padding: 50px 20px;
            text-align: center;
            color: #6b7280;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        .empty-state a {
            display: inline-block;
            margin-top: 14px;
            background: #4f46e5;
            color: #fff;
            padding: 10px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
    </style>

    <div class="apps-wrapper">

        <div class="apps-header">
            <h1>My Applications</h1>
            <p>{{ $applications->count() }} application(s) submitted</p>
        </div>

        @forelse ($applications as $application)
            <div class="app-card">
                <div class="app-info">
                    <h2>{{ $application->job->title ?? 'Job Deleted' }}</h2>
                    <p>{{ $application->job->company->company_name ?? 'N/A' }}</p>
                    @if ($application->job)
                        <a href="{{ route('jobs.show', $application->job->id) }}" class="view-link">View Job →</a>
                    @endif
                </div>
                <span class="status-badge status-{{ $application->status }}">
                    {{ ucfirst($application->status) }}
                </span>
            </div>
        @empty
            <div class="empty-state">
                <p>You haven't applied to any jobs yet.</p>
                <a href="{{ route('jobs.index') }}">Browse Jobs</a>
            </div>
        @endforelse

    </div>
</x-app-layout>