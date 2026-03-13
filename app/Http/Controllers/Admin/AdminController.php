<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::where('status', 'completed')->sum('total_amount');
        
        $recentTransactions = Transaction::with(['user', 'cashier'])
            ->latest()
            ->take(5)
            ->get();
            
        $monthlyRevenue = Transaction::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');
            
        $todayTransactions = Transaction::whereDate('created_at', today())->count();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts', 
            'totalTransactions',
            'totalRevenue',
            'recentTransactions',
            'monthlyRevenue',
            'todayTransactions'
        ));
    }
}
