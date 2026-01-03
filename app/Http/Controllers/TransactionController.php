<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function dashboard()
    {
        // Data Statistik Utama
        $totalSales = Transaction::sum('total_amount');
        $todaySales = Transaction::whereDate('created_at', today())->sum('total_amount');
        $totalTransactions = Transaction::count();

        // Data Grafik 7 Hari Terakhir
        $chartData = Transaction::selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Data Produk Terlaris
        $topProductRaw = DB::table('product_transaction')
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->first();

        $productName = $topProductRaw ? Product::find($topProductRaw->product_id)->name : 'Belum ada data';
        $productSold = $topProductRaw ? $topProductRaw->total_qty : 0;

        return view('dashboard', compact('totalSales', 'todaySales', 'totalTransactions', 'chartData', 'productName', 'productSold'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $cart = $request->input('cart');

        if (!$cart || count($cart) < 3) {
            return back()->with('error', 'Transaksi minimal harus terdiri dari 3 jenis produk.');
        }

        DB::transaction(function () use ($cart) {
            $totalAmount = 0;

            foreach ($cart as $id => $details) {
                $product = Product::find($id);
                $totalAmount += $product->price * $details['quantity'];

                $product->decrement('stock', $details['quantity']);
            }

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'transaction_date' => now(),
            ]);

            foreach ($cart as $id => $details) {
                $product = Product::find($id);
                $transaction->products()->attach($id, [
                    'quantity' => $details['quantity'],
                    'price_at_transaction' => $product->price
                ]);
            }
        });

        return redirect()->route('dashboard')->with('success', 'Transaksi berhasil.');
    }

    public function report()
    {
        $transactions = Transaction::with('user')->orderByDesc('created_at')->get();
        return view('transactions.report', compact('transactions'));
    }
}
