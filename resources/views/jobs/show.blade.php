<x-app-layout>
    <style>
        .job-detail-wrapper { max-width: 800px; margin: 30px auto; padding: 0 15px; }

        .back-link {
            display: inline-block;
            margin-bottom: 16px;
            font-size: 13px;
            color: #6b7280;
            text-decoration: none;
        }
        .back-link:hover { color: #4f46e5; }

        .job-header-card {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 16px;
            padding: 32px;
            color: #fff;
            margin-bottom: 20px;
        }
        .job-header-card .badge {
            background: rgba(255,255,255,0.2);
            display: inline-block;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
            margin-bottom: 14px;
        }
        .job-header-card h1 { font-size: 26px; font-weight: 800; margin-bottom: 8px; }
        .job-header-card .company-line { font-size: 15px; opacity: 0.92; }

        .info-strip {
            display: flex;
            gap: 14px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .info-pill {
            background: rgba(255,255,255,0.15);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .content-card {
            background: #fff;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 20px;
        }
        .content-card h2 {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 12px;
        }
        .content-card p {
            font-size: 14px;
            color: #4b5563;
            line-height: 1.7;
            white-space: pre-line;
        }

        .apply-box {
            background: #fff;
            border-radius: 14px;
            padding: 24px 28px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }
        .apply-box .text strong { display: block; font-size: 15px; color: #1f2937; }
        .apply-box .text span { font-size: 13px; color: #6b7280; }

        .btn-apply {
            background: #16a34a;
            color: #fff;
            border: none;
            padding: 13px 30px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-apply:hover { background: #15803d; }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }
    </style>

    <div class="job-detail-wrapper">

        <a href="{{ route('jobs.index') }}" class="back-link">← Back to all jobs</a>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <div class="job-header-card">
            <div class="badge">{{ str_replace('-', ' ', $job->job_type) }}</div>
            <h1>{{ $job->title }}</h1>
            <div class="company-line">{{ $job->company->company_name ?? 'N/A' }} — 📍 {{ $job->location ?? 'Not specified' }}</div>

            <div class="info-strip">
                <div class="info-pill">💰 {{ $job->salary ? 'Rs. ' . $job->salary : 'Not disclosed' }}</div>
                @if ($job->category)
                    <div class="info-pill">🏷️ {{ $job->category }}</div>
                @endif
                @if ($job->deadline)
                    <div class="info-pill">⏰ Apply by {{ \Carbon\Carbon::parse($job->deadline)->format('d M, Y') }}</div>
                @endif
            </div>
        </div>

        <div class="content-card">
            <h2>Job Description</h2>
            <p>{{ $job->description }}</p>
        </div>

        @if ($job->company && $job->company->description)
            <div class="content-card">
                <h2>About {{ $job->company->company_name }}</h2>
                <p>{{ $job->company->description }}</p>
                @if ($job->company->website)
                    <p style="margin-top:8px;"><strong>Website:</strong> {{ $job->company->website }}</p>
                @endif
            </div>
        @endif

        @if (auth()->user()->role === 'candidate')
            <div class="apply-box">
                <div class="text">
                    <strong>Ready to apply?</strong>
                    <span>Submit your application for this position now.</span>
                </div>
                <form method="POST" action="{{ route('applications.store', $job->id) }}">
                    @csrf
                    <button type="submit" class="btn-apply">Apply Now</button>
                </form>
            </div>
        @endif

    </div>
</x-app-layout>