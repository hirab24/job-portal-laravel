<x-app-layout>
    <style>
        .resumes-wrapper { max-width: 800px; margin: 30px auto; padding: 0 15px; }

        .resumes-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .resumes-header h1 { font-size: 26px; font-weight: 800; color: #1f2937; }
        .resumes-header p { color: #6b7280; font-size: 14px; margin-top: 4px; }

        .btn-new {
            background: #4f46e5;
            color: #fff;
            padding: 11px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }
        .btn-new:hover { background: #4338ca; }

        .resume-card {
            background: #fff;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 14px;
        }
        .resume-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }
        .resume-title-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .resume-icon {
            width: 42px; height: 42px;
            background: #eef2ff;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .resume-card h2 {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
        }
        .resume-card .resume-meta {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 2px;
        }
        .resume-badge {
            background: #f0fdf4;
            color: #16a34a;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .resume-body {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
        }
        .resume-body p {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 6px;
        }
        .resume-body p strong { color: #374151; }

        .resume-actions {
            margin-top: 16px;
            display: flex;
            gap: 18px;
        }
        .resume-actions a {
            color: #4f46e5;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .btn-delete {
            background: none;
            border: none;
            color: #dc2626;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            padding: 0;
        }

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

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }
    </style>

    <div class="resumes-wrapper">

        <div class="resumes-header">
            <div>
                <h1>My Resumes</h1>
                <p>{{ $resumes->count() }} resume(s) saved</p>
            </div>
            <a href="{{ route('resumes.create') }}" class="btn-new">+ New Resume</a>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @forelse ($resumes as $resume)
            <div class="resume-card">
                <div class="resume-card-top">
                    <div class="resume-title-group">
                        <div class="resume-icon">📄</div>
                        <div>
                            <h2>{{ $resume->title }}</h2>
                            <div class="resume-meta">Created {{ $resume->created_at->format('d M, Y') }}</div>
                        </div>
                    </div>
                    @if ($resume->resume_file)
                        <span class="resume-badge">PDF Uploaded</span>
                    @endif
                </div>

                @if ($resume->summary || $resume->skills)
                    <div class="resume-body">
                        @if ($resume->summary)
                            <p><strong>Summary:</strong> {{ Str::limit($resume->summary, 120) }}</p>
                        @endif
                        @if ($resume->skills)
                            <p><strong>Skills:</strong> {{ Str::limit($resume->skills, 100) }}</p>
                        @endif
                    </div>
                @endif

                <div class="resume-actions">
                    @if ($resume->resume_file)
                        <a href="{{ asset('storage/' . $resume->resume_file) }}" target="_blank">View PDF →</a>
                    @endif
                    <form method="POST" action="{{ route('resumes.destroy', $resume->id) }}" onsubmit="return confirm('Are you sure you want to delete this resume?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <p>You haven't created any resume yet.</p>
                <a href="{{ route('resumes.create') }}">Create Your First Resume</a>
            </div>
        @endforelse

    </div>
</x-app-layout>