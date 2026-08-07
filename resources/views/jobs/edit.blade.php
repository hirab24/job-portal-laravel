<x-app-layout>
    <style>
        .form-wrapper { max-width: 650px; margin: 30px auto; padding: 0 15px; }
        .form-card {
            background: #fff;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        .form-card .icon-badge {
            width: 48px; height: 48px;
            background: #eef2ff;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }
        .form-card h1 { font-size: 22px; font-weight: 800; color: #1f2937; margin-bottom: 6px; }
        .form-card .subtitle { font-size: 14px; color: #6b7280; margin-bottom: 26px; }

        .form-row { display: flex; gap: 14px; }
        .form-row .form-group { flex: 1; }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-weight: 600; font-size: 14px; color: #374151; margin-bottom: 6px; }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            box-sizing: border-box;
            font-family: inherit;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
            outline: none;
            border-color: #4f46e5;
        }

        .btn-primary {
            background: #4f46e5;
            color: #fff;
            border: none;
            padding: 13px 28px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
        }
        .btn-primary:hover { background: #4338ca; }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .alert-error ul { margin: 0; padding-left: 18px; }
    </style>

    <div class="form-wrapper">
        <div class="form-card">
            <div class="icon-badge">✏️</div>
            <h1>Edit Job</h1>
            <p class="subtitle">Update the details of your job listing.</p>

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('jobs.update', $job->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Job Title</label>
                    <input type="text" name="title" value="{{ old('title', $job->title) }}">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4">{{ old('description', $job->description) }}</textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Category</label>
                        <input type="text" name="category" value="{{ old('category', $job->category) }}">
                    </div>
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" value="{{ old('location', $job->location) }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Salary</label>
                        <input type="text" name="salary" value="{{ old('salary', $job->salary) }}">
                    </div>
                    <div class="form-group">
                        <label>Job Type</label>
                        <select name="job_type">
                            <option value="full-time" {{ $job->job_type === 'full-time' ? 'selected' : '' }}>Full-time</option>
                            <option value="part-time" {{ $job->job_type === 'part-time' ? 'selected' : '' }}>Part-time</option>
                            <option value="remote" {{ $job->job_type === 'remote' ? 'selected' : '' }}>Remote</option>
                            <option value="contract" {{ $job->job_type === 'contract' ? 'selected' : '' }}>Contract</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Deadline</label>
                    <input type="date" name="deadline" value="{{ $job->deadline }}">
                </div>

                <button type="submit" class="btn-primary">Update Job</button>
            </form>
        </div>
    </div>
</x-app-layout>