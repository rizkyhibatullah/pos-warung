<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\StockMovement;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('pos.index', compact('products'));
    }

    public function checkout(Request $request)
{
    // Validasi data
    $data = $request->validate([
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|integer|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'paid' => 'nullable|numeric|min:0',
    ]);

    DB::beginTransaction();

    try {
        // Buat invoice unik
        $invoice = 'INV-' . strtoupper(Str::random(8));

        // Buat transaksi awal (total nanti diupdate)
        $transaction = Transaction::create([
            'invoice' => $invoice,
            'total' => 0,
            'paid' => $data['paid'] ?? 0,
            'change' => 0,
            'user_id' => auth()->id(),
        ]);

        $total = 0;

        foreach ($data['items'] as $it) {
            $product = Product::lockForUpdate()->find($it['product_id']);

            if (!$product) {
                throw new \Exception('Produk dengan ID '.$it['product_id'].' tidak ditemukan.');
            }

            $qty = (int)$it['quantity'];
            if ($product->stock < $qty) {
                throw new \Exception('Stok tidak cukup untuk produk: '.$product->name);
            }

            $price = $product->price;
            $subtotal = $price * $qty;

            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'price' => $price,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stock', $qty);

            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'out',
                'quantity' => $qty,
                'note' => 'Sale #' . $invoice,
                'user_id' => auth()->id(),
            ]);

            $total += $subtotal;
        }

        $transaction->update([
            'total' => $total,
            'change' => max(0, ($transaction->paid ?? 0) - $total),
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'invoice' => $invoice,
            'transaction_id' => $transaction->id,
            'total' => $total,
        ]);

    } catch (\Throwable $e) {
        DB::rollBack();

        \Log::error('POS checkout error: '.$e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'request' => $request->all(),
        ]);

        return response()->json([
            'success' => false,
            'message' => $e->getMessage() ?: 'Terjadi kesalahan saat menyimpan transaksi'
        ], 500);
    }
}
}