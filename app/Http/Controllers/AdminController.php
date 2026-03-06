<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Expense;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // 1. HITUNG KEUANGAN HARIAN
        $pemasukan_hari_ini = Order::whereDate('created_at', $today)
                                    ->whereIn('status', ['paid', 'completed'])
                                    ->sum('total_price');

        $pengeluaran_hari_ini = Expense::whereDate('date', $today)
                                        ->sum('amount');
        
        $saldo_bersih = $pemasukan_hari_ini - $pengeluaran_hari_ini;
        
        // 2. HITUNG TOTAL SALDO KESELURUHAN
        $total_pemasukan_all = Order::whereIn('status', ['paid', 'completed'])->sum('total_price');
        $total_pengeluaran_all = Expense::sum('amount');
        $total_saldo = $total_pemasukan_all - $total_pengeluaran_all;

        // 3. DATA UNTUK GRAFIK (30 Hari Terakhir)
        $labels = [];
        $data_chart = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d M');
            $data_chart[] = Order::whereDate('created_at', $date)
                                ->whereIn('status', ['paid', 'completed'])
                                ->sum('total_price');
        }

        // 4. MENU TERLARIS
        $top_menus = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_qty'))
            ->with('menu')
            ->whereHas('order', function($query) {
                $query->whereIn('status', ['paid', 'completed']);
            })
            ->groupBy('menu_id')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        // 5. REKAP HARIAN (MODIFIKASI: Gabungan Pemasukan & Pengeluaran)
        // Kita ambil tanggal unik dari kedua tabel agar sinkron
        $dates = Order::select(DB::raw('DATE(created_at) as tanggal'))
                    ->union(Expense::select(DB::raw('DATE(date) as tanggal')))
                    ->distinct()
                    ->orderBy('tanggal', 'desc')
                    ->get();
        $rekap_harian = [];
        foreach ($dates as $d) {
            $tgl = $d->tanggal;

            $pemasukan = Order::whereDate('created_at', $tgl)
                            ->whereIn('status', ['paid', 'completed'])
                            ->sum('total_price');

            $pengeluaran = Expense::whereDate('date', $tgl)
                            ->sum('amount');

            $rekap_harian[] = (object)[
                'tanggal' => $tgl,
                'total_pemasukan' => $pemasukan,    // Pakai 'total_pemasukan'
                'total_pengeluaran' => $pengeluaran, // Pakai 'total_pengeluaran'
                'laba_bersih' => $pemasukan - $pengeluaran
            ];
        }
        return view('admin.dashboard', compact(
            'pemasukan_hari_ini', 
            'pengeluaran_hari_ini', 
            'saldo_bersih', 
            'total_saldo',
            'labels',
            'data_chart',
            'top_menus',
            'rekap_harian'
        ));
    }

    public function destroyByDate($date)
    {
        try {
            DB::beginTransaction();
            // Hapus data order di tanggal tersebut
            Order::whereDate('created_at', $date)->delete();
            // Hapus data pengeluaran di tanggal tersebut
            Expense::whereDate('date', $date)->delete();
            DB::commit();

            return response()->json(['message' => 'Semua data (Pemasukan & Pengeluaran) tanggal ' . $date . ' berhasil dihapus']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
        }
    }
}