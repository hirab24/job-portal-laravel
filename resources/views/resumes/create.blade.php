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

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-weight: 600; font-size: 14px; color: #374151; margin-bottom: 6px; }
        .form-group small { display: block; color: #9ca3af; font-weight: 400; margin-top: 4px; }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            box-sizing: border-box;
            font-family: inherit;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #4f46e5;
        }

        .section-divider {
            border-top: 1.5px dashed #e5e7eb;
            margin: 24px 0;
            padding-top: 22px;
            position: relative;
        }
        .section-divider .or-tag {
            position: absolute;
            top: -12px;
            left: 0;
            background: #fff;
            padding-right: 10px;
            font-size: 12px;
            font-weight: 700;
            color: #9ca3af;
            text-transform: uppercase;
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
            <div class="icon-badge">📄</div>
            <h1>Create Resume</h1>
            <p class="subtitle">Fill the form yourself, or upload a ready-made PDF resume.</p>

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('resumes.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Resume Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. My Pharmacy Resume">
                </div>

                <div class="section-divider">
                    <span class="or-tag">Build It</span>

                    <div class="form-group">
                        <label>Summary</label>
                        <textarea name="summary" rows="3" placeholder="A short intro about yourself">{{ old('summary') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Education</label>
                        <textarea name="education" rows="3" placeholder="Your degrees, institutes, years">{{ old('education') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Experience</label>
                        <textarea name="experience" rows="3" placeholder="Your work experience">{{ old('experience') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Skills</label>
                        <textarea name="skills" rows="2" placeholder="e.g. Communication, MS Office, Patient Care">{{ old('skills') }}</textarea>
                    </div>
                </div>

                <div class="section-divider">
                    <span class="or-tag">Or Upload</span>

                    <div class="form-group">
                        <label>Upload a PDF Resume Instead</label>
                        <input type="file" name="resume_file" accept="application/pdf">
                        <small>Optional. If you fill the form above, you don't need to upload a file.</small>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Save Resume</button>
            </form>
        </div>
    </div>
</x-app-layout>