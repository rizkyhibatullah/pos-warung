<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $salesToday = Transaction::whereDate('created_at', $today)->sum('total');
        $lowStock = Product::where('stock', '<=', 5)->get();

        return view('dashboard', compact('salesToday', 'lowStock'));
    }
}