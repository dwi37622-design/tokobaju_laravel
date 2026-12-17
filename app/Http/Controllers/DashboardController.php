<?php

namespace App\Http\Controllers;

use App\Models\LoginHistory;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    private function shopStats(): array
    {
        return [
            'products' => Product::count(),
            'low_stock' => Product::where('stock', '<=', 5)->count(),
            'orders' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'revenue' => (int) Order::where('status', '!=', 'batal')->sum('total'),
            'recent_orders' => Order::latest()->limit(5)->get(),
        ];
    }

    public function admin()
    {
        return view('admin.dashboard', ['stats' => $this->shopStats()]);
    }

    public function superAdmin()
    {
        return view('super_admin.dashboard', [
            'stats' => $this->shopStats(),
            'users_total' => User::count(),
            'users_by_role' => User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role'),
            'failed_24h' => LoginHistory::whereIn('status', ['failed', 'otp_failed', 'captcha_failed'])
                ->where('created_at', '>=', now()->subDay())->count(),
            'recent_logins' => LoginHistory::with('user')->latest()->limit(8)->get(),
        ]);
    }
}
