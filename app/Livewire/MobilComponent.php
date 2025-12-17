<?php

namespace App\Livewire;

use App\Models\Mobil;
use App\Services\CarApiService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class MobilComponent extends Component
{
    use WithPagination, WithoutUrlPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap';
    public $addPage, $editPage = false;
    public $nopolisi, $merk, $jenis, $kapasitas, $harga, $foto, $id;
    public $search = '';

    // CarAPI fields
    public $year, $model, $trim, $body_type, $engine, $transmission, $fuel_type;
    public $api_trim_id;
    public $selectedMake, $selectedModel, $selectedYear;
    public $availableYears = [], $availableMakes = [], $availableModels = [], $availableTrims = [];

    protected CarApiService $carApiService;
    public function boot(CarApiService $carApiService)
    {
        $this->carApiService = $carApiService;
    }

    public function mount()
    {
        $this->loadYears();
    }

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
        return view('livewire.mobil-component', $data);
    }

    public function create()
    {
        $this->addPage = true;
        $this->loadYears();
    }

    public function loadYears()
    {
        $years = $this->carApiService->getYears();
        $this->availableYears = $years;
    }

    public function updatedSelectedYear($value)
    {
        if ($value) {
            $this->availableMakes = $this->carApiService->getMakes($value);
            $this->availableModels = [];
            $this->availableTrims = [];
            $this->selectedMake = null;
            $this->selectedModel = null;
        }
    }

    public function updatedSelectedMake($value)
    {
        if ($value && $this->selectedYear) {
            $this->availableModels = $this->carApiService->getModels($value, $this->selectedYear);
            $this->availableTrims = [];
            $this->selectedModel = null;
            $this->merk = $value;
        }
    }

    public function updatedSelectedModel($value)
    {
        if ($value && $this->selectedMake && $this->selectedYear) {
            $this->availableTrims = $this->carApiService->getTrims(
                $this->selectedMake,
                $value,
                $this->selectedYear
            );
            $this->model = $value;

            // Debug: Log how many trims were found
            if (empty($this->availableTrims)) {
                session()->flash('info', 'No trims found for this model. You can still auto-fill with basic details.');
            }
        }
    }

    public function selectTrim($trimId)
    {
        $trimDetails = $this->carApiService->getTrimDetails($trimId);

        if ($trimDetails) {
            $this->api_trim_id = $trimId;
            $this->year = $trimDetails['year'] ?? $this->selectedYear;
            $this->model = $trimDetails['model']['name'] ?? $this->selectedModel;
            $this->trim = $trimDetails['name'] ?? null;
            $this->merk = $trimDetails['make']['name'] ?? $this->selectedMake;
            $this->body_type = $trimDetails['body']['type'] ?? null;
            $this->engine = $trimDetails['engine']['name'] ?? null;
            $this->transmission = $trimDetails['transmission']['type'] ?? null;
            $this->fuel_type = $trimDetails['engine']['fuel_type'] ?? null;

            // Map body type to jenis if applicable
            if ($this->body_type) {
                $this->jenis = $this->mapBodyTypeToJenis($this->body_type);
            }
        }
    }

    public function autoFillFromAPI()
    {
        if (empty($this->selectedMake) || empty($this->selectedModel)) {
            session()->flash('error', 'Please select Make and Model first!');
            return;
        }

        // Fill from currently selected values
        $this->merk = $this->selectedMake;
        $this->model = $this->selectedModel;
        $this->year = $this->selectedYear ?? date('Y');

        // Try to get trim details
        $trimDetails = null;

        // If trim is already selected, use that
        if (!empty($this->api_trim_id)) {
            $trimDetails = $this->carApiService->getTrimDetails($this->api_trim_id);
        }
        // Otherwise, try to get the first available trim for this model
        elseif (!empty($this->availableTrims) && count($this->availableTrims) > 0) {
            $firstTrim = $this->availableTrims[0];
            $trimDetails = $this->carApiService->getTrimDetails($firstTrim['id']);
            $this->api_trim_id = $firstTrim['id'];
        }

        // If we got trim details, use them
        if ($trimDetails) {
            $this->body_type = $trimDetails['body']['type'] ?? null;
            $this->engine = $trimDetails['engine']['name'] ?? null;
            $this->transmission = $trimDetails['transmission']['type'] ?? null;
            $this->fuel_type = $trimDetails['engine']['fuel_type'] ?? null;
            $this->trim = $trimDetails['name'] ?? null;

            if ($this->body_type) {
                $this->jenis = $this->mapBodyTypeToJenis($this->body_type);
            }

            session()->flash('success', 'Details auto-filled from API! Please review and add price.');
        } else {
            // Fallback to defaults only if API has no data
            $this->jenis = 'sedan';
            $this->engine = 'Standard Engine';
            $this->transmission = 'Automatic';
            $this->fuel_type = 'Gasoline';

            session()->flash('warning', 'No API data available. Using default values. Please review all fields.');
        }
    }

    protected function mapBodyTypeToJenis($bodyType)
    {
        $bodyType = strtolower($bodyType);

        if (str_contains($bodyType, 'sedan')) {
            return 'sedan';
        } elseif (str_contains($bodyType, 'suv') || str_contains($bodyType, 'crossover')) {
            return 'SUV';
        } elseif (str_contains($bodyType, 'van') || str_contains($bodyType, 'minivan')) {
            return 'MPV';
        } elseif (str_contains($bodyType, 'hatchback')) {
            return 'hatchback';
        } elseif (str_contains($bodyType, 'jeep')) {
            return 'jeep';
        } elseif (str_contains($bodyType, 'pickup') || str_contains($bodyType, 'truck')) {
            return 'pickup';
        } elseif (str_contains($bodyType, 'sport') || str_contains($bodyType, 'performance')) {
            return 'sport';
        } elseif (str_contains($bodyType, 'coupe')) {
            return 'coupe';
        } elseif (str_contains($bodyType, 'wagon')) {
            return 'wagon';
        } elseif (str_contains($bodyType, 'electric') || str_contains($bodyType, 'ev')) {
            return 'EV';
        } elseif (str_contains($bodyType, 'hybrid')) {
            return 'hybrid';
        } elseif (str_contains($bodyType, 'convertible') || str_contains($bodyType, 'cabriolet')) {
            return 'convertible';
        }

        return 'sedan'; // default
    }
    public function store()
    {
        $this->validate([
            'nopolisi' => 'required',
            'merk' => 'required',
            'jenis' => 'required',
            'kapasitas' => 'required|numeric',
            'harga' => 'required|numeric',
            'foto' => 'required|image|max:2048'
        ], [
            'nopolisi.required' => 'Nomor Polisi tidak boleh kosong!',
            'merk.required' => 'Merk tidak boleh kosong!',
            'jenis.required' => 'Jenis Mobil tidak boleh kosong!',
            'kapasitas.required' => 'Kapasitas tidak boleh kosong!',
            'kapasitas.numeric' => 'Kapasitas harus berupa angka!',
            'harga.required' => 'Harga tidak boleh kosong!',
            'harga.numeric' => 'Harga harus berupa angka!',
            'foto.required' => 'Foto tidak boleh kosong!',
            'foto.image' => 'Foto harus berupa gambar (jpg, png, jpeg)!',
            'foto.max' => 'Ukuran foto maksimal 2MB!'
        ]);

        $this->foto->storeAs('public/mobil', $this->foto->hashName());

        $carData = [
            'user_id' => auth()->user()->id,
            'nopolisi' => $this->nopolisi,
            'merk' => $this->merk,
            'year' => $this->year,
            'model' => $this->model,
            'trim' => $this->trim,
            'jenis' => $this->jenis,
            'body_type' => $this->body_type,
            'engine' => $this->engine,
            'transmission' => $this->transmission,
            'fuel_type' => $this->fuel_type,
            'kapasitas' => $this->kapasitas,
            'harga' => $this->harga,
            'foto' => $this->foto->hashName(),
            'api_trim_id' => $this->api_trim_id,
        ];

        Mobil::create($carData);
        session()->flash('success', 'Berhasil Simpan data!');
        $this->reset();
    }
    public function edit($id)
    {
        $mobil = Mobil::find($id);

        if (!$mobil) {
            session()->flash('error', 'Mobil tidak ditemukan!');
            return;
        }

        $this->id = $id;
        $this->nopolisi = $mobil->nopolisi;
        $this->merk = $mobil->merk;
        $this->year = $mobil->year;
        $this->model = $mobil->model;
        $this->trim = $mobil->trim;
        $this->jenis = $mobil->jenis;
        $this->body_type = $mobil->body_type;
        $this->engine = $mobil->engine;
        $this->transmission = $mobil->transmission;
        $this->fuel_type = $mobil->fuel_type;
        $this->kapasitas = $mobil->kapasitas;
        $this->harga = $mobil->harga;
        $this->api_trim_id = $mobil->api_trim_id;

        $this->loadYears();
        $this->editPage = true;
    }
    public function update()
    {
        $mobil = Mobil::find($this->id);

        $updateData = [
            'user_id' => auth()->user()->id,
            'nopolisi' => $this->nopolisi,
            'merk' => $this->merk,
            'year' => $this->year,
            'model' => $this->model,
            'trim' => $this->trim,
            'jenis' => $this->jenis,
            'body_type' => $this->body_type,
            'engine' => $this->engine,
            'transmission' => $this->transmission,
            'fuel_type' => $this->fuel_type,
            'kapasitas' => $this->kapasitas,
            'harga' => $this->harga,
            'api_trim_id' => $this->api_trim_id,
        ];

        if (empty($this->foto)) {
            $mobil->update($updateData);
        } else {
            if (file_exists(public_path('storage/mobil/' . $mobil->foto))) {
                unlink(public_path('storage/mobil/' . $mobil->foto));
            }
            $this->foto->storeAs('public/mobil', $this->foto->hashName());
            $updateData['foto'] = $this->foto->hashName();
            $mobil->update($updateData);
        }

        session()->flash('success', 'Berhasil diubah!');
        $this->reset();
    }
    public function destroy($id)
    {
        $mobil = Mobil::find($id);

        if ($mobil) {
            // Delete photo file if it exists
            $photoPath = public_path('storage/mobil/' . $mobil->foto);
            if (file_exists($photoPath) && is_file($photoPath)) {
                unlink($photoPath);
            }

            $mobil->delete();
            session()->flash('success', 'Berhasil Hapus!');
        } else {
            session()->flash('error', 'Mobil tidak ditemukan!');
        }

        $this->reset();
    }
}
