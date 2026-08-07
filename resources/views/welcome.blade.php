<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'JobPortal') }} — Find Your Dream Job</title>
</head>
<body style="margin:0; font-family: 'Segoe UI', Arial, sans-serif; background:#f8fafc; color:#1f2937;">

    <style>
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .navbar .logo { font-size: 22px; font-weight: 800; color: #4f46e5; }
        .navbar .links a {
            margin-left: 18px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            padding: 9px 18px;
            border-radius: 8px;
        }
        .navbar .links a.primary {
            background: #4f46e5;
            color: #fff;
        }
        .navbar .links a.primary:hover { background: #4338ca; }

        .hero {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            padding: 90px 50px;
            text-align: center;
        }
        .hero h1 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 16px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        .hero p {
            font-size: 17px;
            opacity: 0.9;
            max-width: 550px;
            margin: 0 auto 30px;
        }
        .hero-buttons a {
            display: inline-block;
            padding: 14px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            margin: 0 8px;
        }
        .btn-white { background: #fff; color: #4f46e5; }
        .btn-outline { border: 2px solid #fff; color: #fff; }

        .features {
            max-width: 1000px;
            margin: 70px auto;
            padding: 0 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }
        .feature-card {
            background: #fff;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            text-align: center;
        }
        .feature-card .emoji {
            font-size: 34px;
            margin-bottom: 12px;
        }
        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 8px;
            color: #1f2937;
        }
        .feature-card p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.5;
        }

        .cta {
            background: #0f172a;
            color: #fff;
            text-align: center;
            padding: 60px 30px;
        }
        .cta h2 { font-size: 26px; margin-bottom: 12px; }
        .cta p { color: #94a3b8; margin-bottom: 24px; }
        .cta a {
            background: #4f46e5;
            color: #fff;
            padding: 14px 32px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
        }

        footer {
            text-align: center;
            padding: 25px;
            font-size: 13px;
            color: #9ca3af;
        }
    </style>

    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">JobPortal</div>
        <div class="links">
            @auth
                <a href="{{ route('dashboard') }}" class="primary">Go to Dashboard</a>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="primary">Register</a>
            @endauth
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <h1>Find Your Dream Job or the Perfect Candidate</h1>
        <p>A simple job portal connecting job seekers with employers. Build your resume, apply in one click, and track everything in one place.</p>
        <div class="hero-buttons">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-white">Go to Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="btn-white">Get Started</a>
                <a href="{{ route('login') }}" class="btn-outline">Login</a>
            @endauth
        </div>
    </div>

    <!-- Features -->
    <div class="features">
        <div class="feature-card">
            <div class="emoji">🔍</div>
            <h3>Browse Jobs</h3>
            <p>Explore job listings across categories, locations, and job types — all in one place.</p>
        </div>
        <div class="feature-card">
            <div class="emoji">📄</div>
            <h3>Build Your Resume</h3>
            <p>Create a resume online or upload your own PDF — whichever works best for you.</p>
        </div>
        <div class="feature-card">
            <div class="emoji">📋</div>
            <h3>Track Applications</h3>
            <p>See the status of every application you send — pending, accepted, or rejected.</p>
        </div>
        <div class="feature-card">
            <div class="emoji">🏢</div>
            <h3>For Employers</h3>
            <p>Post jobs, manage applicants, and find the right candidate quickly and easily.</p>
        </div>
    </div>

    <!-- CTA -->
    @guest
    <div class="cta">
        <h2>Ready to get started?</h2>
        <p>Join as a candidate or employer — it only takes a minute.</p>
        <a href="{{ route('register') }}">Create Free Account</a>
    </div>
    @endguest

    <footer>
        &copy; {{ date('Y') }} JobPortal. All rights reserved.
    </footer>

</body>
</html>