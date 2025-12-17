<?php

namespace App\Livewire;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class LihatTransaksi extends Component
{
    use WithPagination, WithoutUrlPagination;

    #[On('lihat-transaksi')]
    public function render()
    {
        $data['transaksi'] = Transaksi::paginate(10);
        return view('livewire.lihat-transaksi', $data);
    }
    public function proses($id)
    {
        $transaksi = Transaksi::find($id);
        $transaksi->update([
            'status' => 'PROSES'
        ]);
        session()->flash('success', 'Berhasil Proses Data');
    }
    public function selesai($id)
    {
        $transaksi = Transaksi::find($id);
        $transaksi->update([
            'status' => 'SELESAI'
        ]);
        session()->flash('success', 'Berhasil Proses Data');
    }

    public function invoice($id)
    {
        $transaksi = Transaksi::with(['mobil', 'user'])->find($id);

        if (!$transaksi) {
            session()->flash('error', 'Transaksi tidak ditemukan!');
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
