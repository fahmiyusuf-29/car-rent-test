<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data['mobil'] = Mobil::count();
        $data['user'] = User::count();
        $data['transaksi'] = Transaksi::where('status', 'SELESAI')->sum('total');
        $data['pending'] = Transaksi::where('status', 'WAIT')->count();
        $data['onProgress'] = Transaksi::where('status', 'PROSES')->count();

        // Recent transactions
        $data['recentTransaksi'] = Transaksi::with(['mobil', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(7)
            ->get();

        // Monthly revenue for chart (last 6 months)
        $data['monthlyRevenue'] = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenue = Transaksi::where('status', 'SELESAI')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total');
            $data['monthlyRevenue'][] = [
                'month' => $month->format('M Y'),
                'revenue' => $revenue
            ];
        }

        // Popular cars
        $data['popularCars'] = Transaksi::selectRaw('mobil_id, COUNT(*) as rental_count')
            ->groupBy('mobil_id')
            ->orderBy('rental_count', 'desc')
            ->limit(5)
            ->with('mobil')
            ->get();

        return view('home', $data);
    }
}
