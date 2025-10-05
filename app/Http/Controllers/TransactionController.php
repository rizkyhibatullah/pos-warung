<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Barryvdh\DomPDF\Facade\Pdf; // alias dari package


class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::orderBy('created_at', 'desc')->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = \App\Models\Transaction::with(['items.product'])->findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }

        public function receipt($id)
    {
        $transaction = Transaction::with(['items.product'])->findOrFail($id);

        // view HTML yang rapi untuk struk
        return view('transactions.receipt', compact('transaction'));
    }

    // Generate PDF (stream atau download)
    public function receiptPdf($id)
    {
        $transaction = Transaction::with(['items.product'])->findOrFail($id);

        $pdf = Pdf::loadView('transactions.receipt_pdf', compact('transaction'));

        // stream di browser (ubah ->download('struk.pdf') bila mau langsung download)
        return $pdf->stream('struk_'.$transaction->invoice.'.pdf');
    }

    public function debts()
    {
        $debts = Transaction::where('payment_status', 'belum_lunas')->get();
        return view('transactions.debts', compact('debts'));
    }

    public function payForm($id)
{
    $transaction = Transaction::findOrFail($id);
    return view('transactions.pay', compact('transaction'));
}

public function pay(Request $request, $id)
{
    $transaction = Transaction::findOrFail($id);

    $request->validate([
        'amount' => 'required|numeric|min:1',
    ]);

    $remaining = $transaction->remaining_amount - $request->amount;

    if ($remaining <= 0) {
        $transaction->update([
            'payment_status' => 'lunas',
            'remaining_amount' => 0,
        ]);
    } else {
        $transaction->update(['remaining_amount' => $remaining]);
    }

    return redirect()->route('transactions.debts')
        ->with('success', 'Pelunasan berhasil diperbarui!');
}



}