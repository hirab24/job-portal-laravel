<x-app-layout>
    <style>
        .applicants-wrapper { max-width: 800px; margin: 30px auto; padding: 0 15px; }

        .back-link {
            display: inline-block;
            margin-bottom: 16px;
            font-size: 13px;
            color: #6b7280;
            text-decoration: none;
        }
        .back-link:hover { color: #4f46e5; }

        .applicants-header { margin-bottom: 22px; }
        .applicants-header h1 { font-size: 24px; font-weight: 800; color: #1f2937; }
        .applicants-header p { color: #6b7280; font-size: 14px; margin-top: 4px; }

        .applicant-card {
            background: #fff;
            border-radius: 14px;
            padding: 20px 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }
        .applicant-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .applicant-avatar {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: #eef2ff;
            color: #4f46e5;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 16px;
            flex-shrink: 0;
        }
        .applicant-info h2 {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
        }
        .applicant-info p {
            font-size: 13px;
            color: #6b7280;
            margin-top: 2px;
        }

        .status-select-wrap select {
            padding: 9px 14px;
            border-radius: 10px;
            border: 1.5px solid #e5e7eb;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            background: #fff;
        }
        .status-select-wrap select.pending { color: #92400e; border-color: #fde68a; }
        .status-select-wrap select.accepted { color: #065f46; border-color: #a7f3d0; }
        .status-select-wrap select.rejected { color: #991b1b; border-color: #fecaca; }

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

    <div class="applicants-wrapper">

        <a href="{{ route('jobs.index') }}" class="back-link">← Back to all jobs</a>

        <div class="applicants-header">
            <h1>Applicants for: {{ $job->title }}</h1>
            <p>{{ $applications->count() }} candidate(s) applied</p>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @forelse ($applications as $application)
            <div class="applicant-card">
                <div class="applicant-left">
                    <div class="applicant-avatar">{{ strtoupper(substr($application->user->name, 0, 1)) }}</div>
                    <div class="applicant-info">
                        <h2>{{ $application->user->name }}</h2>
                        <p>{{ $application->user->email }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('applications.updateStatus', $application->id) }}" class="status-select-wrap">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="{{ $application->status }}" onchange="this.className = this.value; this.form.submit()">
                        <option value="pending" {{ $application->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="accepted" {{ $application->status === 'accepted' ? 'selected' : '' }}>✅ Accepted</option>
                        <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
                    </select>
                </form>
            </div>
        @empty
            <div class="empty-state">
                <p>No applications yet for this job.</p>
            </div>
        @endforelse

    </div>
</x-app-layout>