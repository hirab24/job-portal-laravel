<style>
    .app-navbar {
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .nav-inner {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 64px;
    }
    .nav-left {
        display: flex;
        align-items: center;
        gap: 30px;
    }
    .nav-logo {
        font-size: 20px;
        font-weight: 800;
        color: #4f46e5;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .nav-links {
        display: flex;
        gap: 6px;
    }
    .nav-links a {
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        color: #6b7280;
        padding: 8px 14px;
        border-radius: 8px;
        transition: all 0.15s ease;
    }
    .nav-links a:hover {
        background: #f3f4f6;
        color: #1f2937;
    }
    .nav-links a.active {
        background: #eef2ff;
        color: #4f46e5;
    }
    .nav-right {
        position: relative;
    }
    .nav-user-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        padding: 7px 14px;
        border-radius: 20px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }
    .nav-avatar {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #4f46e5;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
    }
    .nav-dropdown {
        position: absolute;
        right: 0;
        top: 45px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        min-width: 180px;
        overflow: hidden;
        border: 1px solid #eee;
    }
    .nav-dropdown a, .nav-dropdown button {
        display: block;
        width: 100%;
        text-align: left;
        padding: 11px 16px;
        font-size: 14px;
        color: #374151;
        text-decoration: none;
        background: none;
        border: none;
        cursor: pointer;
    }
    .nav-dropdown a:hover, .nav-dropdown button:hover {
        background: #f9fafb;
    }
    .nav-role-badge {
        font-size: 10px;
        background: #eef2ff;
        color: #4f46e5;
        padding: 2px 8px;
        border-radius: 10px;
        font-weight: 700;
        text-transform: uppercase;
        margin-left: 6px;
    }
    @media (max-width: 768px) {
        .nav-links { display: none; }
    }
</style>

<nav class="app-navbar" x-data="{ open: false }">
    <div class="nav-inner">

        <div class="nav-left">
            <a href="{{ route('dashboard') }}" class="nav-logo">
                🧩 JobPortal
            </a>

            <div class="nav-links">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

                @if (auth()->user()->role === 'candidate')
                    <a href="{{ route('jobs.index') }}" class="{{ request()->routeIs('jobs.index') ? 'active' : '' }}">Browse Jobs</a>
                    <a href="{{ route('resumes.index') }}" class="{{ request()->routeIs('resumes.*') ? 'active' : '' }}">My Resumes</a>
                    <a href="{{ route('applications.my') }}" class="{{ request()->routeIs('applications.my') ? 'active' : '' }}">My Applications</a>
                @endif

                @if (auth()->user()->role === 'employer')
                    <a href="{{ route('jobs.index') }}" class="{{ request()->routeIs('jobs.index') ? 'active' : '' }}">All Jobs</a>
                    <a href="{{ route('jobs.create') }}" class="{{ request()->routeIs('jobs.create') ? 'active' : '' }}">Post a Job</a>
                    <a href="{{ route('company.create') }}" class="{{ request()->routeIs('company.create') ? 'active' : '' }}">Company Profile</a>
                @endif
            </div>
        </div>

        <div class="nav-right">
            <button class="nav-user-btn" @click="open = !open" @click.away="open = false">
                <div class="nav-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                {{ auth()->user()->name }}
                <span class="nav-role-badge">{{ auth()->user()->role }}</span>
            </button>

            <div class="nav-dropdown" x-show="open" x-cloak style="display:none;">
                <a href="{{ route('profile.edit') }}">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Log Out</button>
                </form>
            </div>
        </div>

    </div>
</nav>