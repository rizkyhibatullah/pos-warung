<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class DebtController extends Controller
{
    // Tampilkan daftar pelanggan yang berutang
    public function index()
    {
        $transactions = Transaction::where('payment_status', 'belum_lunas')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('debt.index', compact('transactions'));
    }

    // Catat pelunasan 
    public function pay(Request $request, Transaction $transaction)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        if ($transaction->payment_status === 'lunas') {
            return back()->with('error', 'Transaksi ini sudah lunas.');
        }

        DB::beginTransaction();

        try {
            $paidNow = $request->amount;
            $totalPaid = $transaction->paid + $paidNow;

            if ($totalPaid >= $transaction->total) {
                $transaction->update([
                    'paid' => $transaction->total,
                    'remaining_amount' => 0,
                    'payment_status' => 'lunas'
                ]);
            } else {
                $transaction->update([
                    'paid' => $totalPaid,
                    'remaining_amount' => $transaction->total - $totalPaid
                ]);
            }

            DB::commit();
            return back()->with('success', 'Pelunasan berhasil disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}