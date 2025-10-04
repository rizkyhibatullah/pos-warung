<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'daily'); // default harian

        // existing summary
        $todaySales = Transaction::whereDate('created_at', Carbon::today())->sum('total');
        $monthSales = Transaction::whereMonth('created_at', Carbon::now()->month)->sum('total');
        $totalTransactions = Transaction::count();

        // --- Grafik: 30 hari terakhir (daily) ---
        $startDate = Carbon::today()->subDays(29); // 30 hari termasuk hari ini
        $dailyQuery = Transaction::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total_sales')
            )
            ->whereDate('created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total_sales', 'date') // [ '2025-09-06' => 120000, ... ]
            ->toArray();

        $dailyLabels = [];
        $dailyData = [];
        for ($i = 0; $i < 30; $i++) {
            $d = $startDate->copy()->addDays($i);
            $key = $d->format('Y-m-d');
            $dailyLabels[] = $d->format('d M');
            $dailyData[] = isset($dailyQuery[$key]) ? (float)$dailyQuery[$key] : 0;
        }

        // --- Grafik: 12 bulan terakhir (monthly) ---
        $startMonth = Carbon::now()->startOfMonth()->subMonths(11); // 12 bulan
        $monthlyQuery = Transaction::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as period'),
                DB::raw('SUM(total) as total_sales')
            )
            ->where('created_at', '>=', $startMonth)
            ->groupBy('period')
            ->orderBy('period')
            ->get()
            ->pluck('total_sales', 'period')
            ->toArray();

        $monthlyLabels = [];
        $monthlyData = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $startMonth->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $monthlyLabels[] = $m->format('M Y'); // e.g. Sep 2025
            $monthlyData[] = isset($monthlyQuery[$key]) ? (float)$monthlyQuery[$key] : 0;
        }

        // also keep reports list (existing functionality)
        if ($filter === 'monthly') {
            $reports = Transaction::select(
                    DB::raw('DATE_FORMAT(created_at, "%Y-%m") as period'),
                    DB::raw('SUM(total) as total_sales'),
                    DB::raw('COUNT(id) as transaction_count')
                )
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->get();
        } else {
            $reports = Transaction::select(
                    DB::raw('DATE(created_at) as period'),
                    DB::raw('SUM(total) as total_sales'),
                    DB::raw('COUNT(id) as transaction_count')
                )
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->get();
        }

        return view('reports.index', compact(
            'reports',
            'filter',
            'todaySales',
            'monthSales',
            'totalTransactions',
            'dailyLabels',
            'dailyData',
            'monthlyLabels',
            'monthlyData'
        ));
    }
}