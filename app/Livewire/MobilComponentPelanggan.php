<?php

namespace App\Livewire;

use App\Models\Mobil;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class MobilComponentPelanggan extends Component
{
    use WithPagination, WithoutUrlPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap';
    public $addPage, $editPage = false;
    public $nopolisi, $merk, $jenis, $kapasitas, $harga, $foto, $id;
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Mobil::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('merk', 'like', '%' . $this->search . '%')
                  ->orWhere('model', 'like', '%' . $this->search . '%')
                  ->orWhere('nopolisi', 'like', '%' . $this->search . '%')
                  ->orWhere('jenis', 'like', '%' . $this->search . '%');
            });
        }

        $data['mobil'] = $query->paginate(10);
        return view('livewire.mobil-component-pelanggan', $data)
        ->layout('layout.template-pelanggan');
    }
    public function create()
    {
        $this->addPage = true;
    }
}
