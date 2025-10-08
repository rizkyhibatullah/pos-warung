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
        // Validasi data input
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'paid' => 'nullable|numeric|min:0',
            'customer_name' => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();

        try {
            // Buat kode invoice unik
            $invoice = 'INV-' . strtoupper(Str::random(8));

            // Inisialisasi total & status awal
            $total = 0;

            // Buat transaksi awal (sementara total = 0)
            $transaction = Transaction::create([
                'invoice' => $invoice,
                'total' => 0,
                'paid' => $data['paid'] ?? 0,
                'change' => 0,
                'customer_name' => $data['customer_name'] ?? 'Umum',
                'payment_status' => 'belum_lunas', // default dulu
                'remaining_amount' => 0,
                'user_id' => auth()->id(),
            ]);

            // Loop setiap item pembelian
            foreach ($data['items'] as $it) {
                $product = Product::lockForUpdate()->find($it['product_id']);

                if (!$product) {
                    throw new \Exception('Produk tidak ditemukan: ID ' . $it['product_id']);
                }

                $qty = (int)$it['quantity'];
                if ($product->stock < $qty) {
                    throw new \Exception('Stok tidak cukup untuk produk: ' . $product->name);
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

                // Kurangi stok
                $product->decrement('stock', $qty);

                // Catat pergerakan stok
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'out',
                    'quantity' => $qty,
                    'note' => 'Penjualan #' . $invoice,
                    'user_id' => auth()->id(),
                ]);

                $total += $subtotal;
            }

            // Hitung status pembayaran
            $paid = $data['paid'] ?? 0;
            $remaining = max(0, $total - $paid);
            $status = $paid >= $total ? 'lunas' : 'belum_lunas';

            // Update transaksi final
            $transaction->update([
                'total' => $total,
                'change' => max(0, $paid - $total),
                'payment_status' => $status,
                'remaining_amount' => $remaining,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'invoice' => $invoice,
                'transaction_id' => $transaction->id,
                'total' => $total,
                'payment_status' => $status,
                'remaining' => $remaining,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            \Log::error('POS checkout error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Terjadi kesalahan saat menyimpan transaksi',
            ], 500);
        }
    }
}