<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | ThriftShop UiTMCJ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .admin-shell { display: grid; grid-template-columns: 220px minmax(0, 1fr); min-height: 100vh; }
        .admin-sidebar { background: var(--dark); color: #fff; padding: 24px 16px; }
        .admin-sidebar a { display: block; padding: 10px 12px; border-radius: 8px; margin-bottom: 4px; opacity: .85; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: var(--dark-2); opacity: 1; color: var(--gold); }
        .admin-main { padding: 30px; }
        .stat-card { background: #fff; border-radius: 4px; border: 1px solid var(--line); padding: 20px; }
        .stat-card .value { font-size: 28px; font-weight: 700; }
        .stat-card .label { color: var(--muted); font-size: 13px; }
    </style>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <h3 style="color: var(--gold); margin-top:0;"><i class="fas fa-shield-alt"></i> Admin Portal</h3>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="fas fa-flag"></i> Reports</a>
            <a href="{{ route('home') }}"><i class="fas fa-arrow-left"></i> Back to Site</a>
            <form method="POST" action="{{ route('admin.logout') }}" style="margin-top: 20px;">
                @csrf
                <button type="submit" class="btn btn-outline btn-block" style="color:#fff;">Logout</button>
            </form>
        </aside>
        <div class="admin-main">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</body>
</html>
