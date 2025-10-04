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


}