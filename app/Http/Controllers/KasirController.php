<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Expense;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        // Mengambil menu dan mengelompokkan berdasarkan kategori
        $menus = Menu::all()->groupBy('category'); 
        return view('kasir.dashboard', compact('menus'));
    }

   public function storeOrder(Request $request)
    {
        if (!$request->items || count($request->items) == 0) {
            return response()->json(['message' => 'Keranjang kosong'], 400);
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => auth()->id() ?? 1,
                'table_number' => $request->table_number,
                'total_price' => $request->total_price,
                'status' => 'pending'
            ]);

            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id'  => $item['id'],
                    'quantity' => $item['qty'], // SESUAI DATABASE: quantity
                    'subtotal' => $item['price'] * $item['qty'] // SESUAI DATABASE: subtotal
                ]);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Pesanan Berhasil!']);
            
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function getOrdersToday()
    {
        // Eager Loading (with) agar tidak berat saat load nama menu
        $orders = Order::with(['items.menu'])
                    ->whereDate('created_at', Carbon::today())
                    ->orderBy('created_at', 'desc')
                    ->get();
                        
        return view('kasir.orders_list', compact('orders'));
    }

    public function completePayment(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'required',
            'amount_paid' => 'nullable|numeric'
        ]);

        $order = Order::findOrFail($id);
        
        $order->update([
            'status' => 'completed',
            'payment_method' => $request->payment_method,
            // Jika kamu punya kolom 'amount_paid' di tabel orders, buka comment di bawah:

        ]);

    return response()->json(['status' => 'success', 'message' => 'Pembayaran berhasil diproses']);
}

    public function storeExpense(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'amount' => 'required|numeric',
        ]);

        try {
            Expense::create([
                'description' => $request->description,
                'amount' => $request->amount,
                'date' => Carbon::today()
            ]);

            return response()->json(['message' => 'Pengeluaran berhasil dicatat!']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mencatat pengeluaran'], 500);
        }
    }
}