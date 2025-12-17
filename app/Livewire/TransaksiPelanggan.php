<?php

namespace App\Livewire;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class TransaksiPelanggan extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        // Get transactions for the logged-in customer
        $data['transaksi'] = Transaksi::where('user_id', auth()->id())
            ->with(['mobil'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.transaksi-pelanggan', $data);
    }

    public function cancelOrder($id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            session()->flash('error', 'Transaksi tidak ditemukan!');
            return;
        }

        // Check if this transaction belongs to the logged-in user
        if ($transaksi->user_id !== auth()->id()) {
            session()->flash('error', 'Anda tidak memiliki akses ke transaksi ini!');
            return;
        }

        // Only allow cancellation for WAIT status (pending approval)
        if ($transaksi->status !== 'WAIT') {
            session()->flash('error', 'Hanya transaksi yang menunggu persetujuan yang bisa dibatalkan!');
            return;
        }

        // Update status to BATAL (cancelled)
        $transaksi->status = 'BATAL';
        $transaksi->save();

        session()->flash('success', 'Pesanan berhasil dibatalkan!');
    }

    public function invoice($id)
    {
        $transaksi = Transaksi::with(['mobil', 'user'])->find($id);

        if (!$transaksi) {
            session()->flash('error', 'Transaksi tidak ditemukan!');
            return;
        }

        // Check if this transaction belongs to the logged-in user
        if ($transaksi->user_id !== auth()->id()) {
            session()->flash('error', 'Anda tidak memiliki akses ke transaksi ini!');
            return;
        }

        $data['transaksi'] = $transaksi;
        $pdf = Pdf::loadView('transaksi.invoice', $data)->output();

        return response()->streamDownload(
            fn () => print($pdf),
            "invoice-" . str_pad($id, 6, '0', STR_PAD_LEFT) . ".pdf"
        );
    }
}
