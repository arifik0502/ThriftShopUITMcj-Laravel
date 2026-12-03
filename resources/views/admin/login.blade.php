<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | ThriftShop</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body style="background: var(--gray-bg); min-height:100vh; display:flex; align-items:center; justify-content:center;">
    <div class="card" style="max-width: 420px; width: 92%;">
        <div style="margin-bottom:20px;">
            <h1 style="margin: 10px 0 0;">Admin Portal</h1>
            <p style="color: var(--muted);">Sign in with your administrator account</p>
        </div>

        {{-- NOTE: the original admin-login.php rendered a "Default Credentials"
             box with the admin email and password directly on this public
             page. That information-disclosure banner has been removed. --}}

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            <div class="form-group">
                <label>Admin Email</label>
                <input type="email" name="email" class="form-control" required placeholder="admin@admin.thrift.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-sign-in-alt"></i> Login to Dashboard</button>
        </form>

        <p style="text-align:center; margin-top:20px; font-size:13px; color: var(--muted);">
            Only {{ config('thriftshop.admin_email_domain') }} accounts may access this portal. All attempts are logged.
        </p>
        <p style="text-align:center;"><a href="{{ route('home') }}" style="color: var(--muted);"><i class="fas fa-arrow-left"></i> Back to Main Site</a></p>
    </div>
</body>
</html>
