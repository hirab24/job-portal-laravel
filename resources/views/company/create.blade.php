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
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            box-sizing: border-box;
            font-family: inherit;
            transition: border-color 0.15s ease;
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
            <div class="icon-badge">🏢</div>
            <h1>Complete Your Company Profile</h1>
            <p class="subtitle">This info will be shown to candidates on your job posts.</p>

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('company.store') }}">
                @csrf

                <div class="form-group">
                    <label>Company Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}" placeholder="e.g. Arbisoft">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="What does your company do?">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="e.g. Lahore, Pakistan">
                </div>

                <div class="form-group">
                    <label>Website</label>
                    <input type="text" name="website" value="{{ old('website') }}" placeholder="e.g. company.com">
                </div>

                <button type="submit" class="btn-primary">Save Company Profile</button>
            </form>
        </div>
    </div>
</x-app-layout>