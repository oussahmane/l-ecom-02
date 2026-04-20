<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => \App\Models\Product::count(),
            'categories' => \App\Models\Category::count(),
            'orders' => \App\Models\Order::count(),
            'users' => \App\Models\User::count(),
            'revenue' => \App\Models\Order::where('payment_status', 'paid')->sum('total_amount'),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
