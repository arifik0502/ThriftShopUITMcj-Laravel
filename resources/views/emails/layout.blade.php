<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin:0; padding:0; }
    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
    .header { background: {{ $headerBg ?? 'linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%)' }}; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
    .content { padding: 30px; background: #f9f9f9; }
    .footer { background: #2d2d2d; color: #999; padding: 20px; text-align: center; font-size: 12px; border-radius: 0 0 10px 10px; }
    .box { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; }
</style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>@yield('heading')</h1>
        </div>
        <div class="content">
            @yield('content')
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} ThriftShop UiTMCJ. All rights reserved.</p>
            <p>This is an automated message, please do not reply.</p>
        </div>
    </div>
</body>
</html>
