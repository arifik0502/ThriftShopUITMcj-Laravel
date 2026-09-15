<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\ErrorLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

/**
 * Original: admin-dashboard.php + the stats helpers in admin-functions.php.
 *
 * Dropped entirely: detectAndLogErrors(), which re-read the whole plain-
 * text error.log file with a regex on every single dashboard page load,
 * looking for lines it hadn't already re-inserted into error_logs in the
 * last hour. That's both slow (unbounded file growth = unbounded work
 * per request) and redundant once real logging exists — see the
 * `errorlog_compat` channel in config/logging.php and the note on the
 * ErrorLog model. The admin error list below now just reads the
 * error_logs table directly.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $userStats = [
            'total_users' => User::count(),
            'new_this_week' => User::where('created_at', '>=', now()->subDays(7))->count(),
            'new_this_month' => User::where('created_at', '>=', now()->subDays(30))->count(),
            'active_users' => User::where('last_login', '>=', now()->subDays(7))->count(),
            'users_by_month' => User::where('created_at', '>=', now()->subMonths(6))
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count")
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
        ];

        $systemStats = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('status', '!=', 'pending')->sum('total_amount'),
            'pending_reports' => Report::where('status', 'pending')->count(),
            'unresolved_errors' => ErrorLog::where('status', '!=', 'resolved')->count(),
        ];

        return view('admin.dashboard', [
            'userStats' => $userStats,
            'systemStats' => $systemStats,
            'recentErrors' => ErrorLog::where('status', '!=', 'resolved')->latest()->take(5)->get(),
            'pendingReports' => Report::with('reporter')->where('status', 'pending')->latest()->take(5)->get(),
            'activities' => AdminActivityLog::with('admin')->latest()->take(10)->get(),
        ]);
    }
}
