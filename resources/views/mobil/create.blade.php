<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Add Mobil</h6>
                <form>
                    <div class="mb-3">
                        <label for="nopolisi" class="form-label">Nomor Polisi</label>
                        <input type="text" class="form-control" wire:model="nopolisi" id="nopolisi"
                            value="{{ @old('nopolisi') }}">
                        @error('nopolisi')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">
                    <h6 class="mb-3">Car Details from API (Optional)</h6>
                    <p class="text-muted small">Select car details from database or enter manually below</p>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="selectedYear" class="form-label">Year</label>
                                <select class="form-select" wire:model.live="selectedYear">
                                    <option value="">Select Year</option>
                                    @foreach($availableYears as $year)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="selectedMake" class="form-label">Make</label>
                                <select class="form-select" wire:model.live="selectedMake" @if(empty($selectedYear)) disabled @endif>
                                    <option value="">Select Make</option>
                                    @foreach($availableMakes as $make)
                                        <option value="{{ $make['name'] }}">{{ $make['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="selectedModel" class="form-label">Model</label>
                                <select class="form-select" wire:model.live="selectedModel" @if(empty($selectedMake)) disabled @endif>
                                    <option value="">Select Model</option>
                                    @if(is_array($availableModels))
                                        @foreach($availableModels as $model)
                                            <option value="{{ is_array($model) ? ($model['name'] ?? $model) : $model }}">
                                                {{ is_array($model) ? ($model['name'] ?? $model) : $model }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <div wire:loading wire:target="selectedModel" class="text-primary small mt-1">
                                    Loading trims...
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="trim" class="form-label">Trim (Optional)</label>
                                <select class="form-select" wire:change="selectTrim($event.target.value)" @if(empty($selectedModel)) disabled @endif>
                                    <option value="">Select Trim</option>
                                    @if(is_array($availableTrims))
                                        @foreach($availableTrims as $index => $trim)
                                            @if(is_array($trim) && isset($trim['id']))
                                                @php
                                                    // Build trim label from available data
                                                    $parts = [];
                                                    if (isset($trim['name']) && $trim['name']) {
                                                        $parts[] = $trim['name'];
                                                    }
                                                    if (isset($trim['description']) && $trim['description']) {
                                                        $parts[] = $trim['description'];
                                                    }
                                                    if (empty($parts)) {
                                                        // Fallback: Show make/model if available
                                                        if (isset($trim['make']['name'])) $parts[] = $trim['make']['name'];
                                                        if (isset($trim['model']['name'])) $parts[] = $trim['model']['name'];
                                                    }
                                                    $trimName = !empty($parts) ? implode(' ', $parts) : ('Option ' . ($loop->iteration));
                                                    $trimYear = $trim['year'] ?? '';
                                                @endphp
                                                <option value="{{ $trim['id'] }}">
                                                    {{ $trimName }} @if($trimYear) ({{ $trimYear }}) @endif
                                                </option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                                <div class="mt-1">
                                    <span wire:loading wire:target="selectedModel" class="text-primary small">
                                        Loading trims...
                                    </span>
                                    @if(!empty($availableTrims) && !$errors->has('selectedModel'))
                                        <small class="text-success">{{ count($availableTrims) }} trims available</small>
                                    @elseif(empty($availableTrims) && !empty($selectedModel))
                                        <small class="text-muted" wire:loading.remove wire:target="selectedModel">
                                            No trims available - you can still use Auto-Fill button
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(!empty($selectedMake) && !empty($selectedModel))
                    <div class="text-center mb-3">
                        <button type="button" wire:click="autoFillFromAPI" class="btn btn-primary btn-lg">
                            <i class="fa fa-magic me-2"></i>Auto-Fill Details from API
                        </button>
                        <p class="text-muted small mt-2">Click to populate all fields below (except Price)</p>
                    </div>
                    @endif

                    <hr class="my-4">
                    <h6 class="mb-3">Manual Entry</h6>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="merk" class="form-label">Merk</label>
                                <input type="text" class="form-control" wire:model="merk" id="merk"
                                    value="{{ @old('merk') }}" placeholder="e.g., Toyota">
                                @error('merk')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="model" class="form-label">Model</label>
                                <input type="text" class="form-control" wire:model="model" id="model"
                                    placeholder="e.g., Camry">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="year" class="form-label">Year</label>
                                <input type="text" class="form-control" wire:model="year" id="year"
                                    placeholder="e.g., 2024">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="engine" class="form-label">Engine</label>
                                <input type="text" class="form-control" wire:model="engine" id="engine"
                                    placeholder="e.g., 2.5L 4-Cylinder">
                                <small class="text-muted">Auto-filled from API (editable)</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="transmission" class="form-label">Transmission</label>
                                <input type="text" class="form-control" wire:model="transmission" id="transmission"
                                    placeholder="e.g., Automatic">
                                <small class="text-muted">Auto-filled from API (editable)</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="fuel_type" class="form-label">Fuel Type</label>
                                <input type="text" class="form-control" wire:model="fuel_type" id="fuel_type"
                                    placeholder="e.g., Gasoline">
                                <small class="text-muted">Auto-filled from API (editable)</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis Mobil</label>
                                <select name="" class="form-select" wire:model="jenis">
                                    <option value="">--Pilih--</option>
                                    <option value="sedan">Sedan</option>
                                    <option value="MPV">MPV</option>
                                    <option value="SUV">SUV</option>
                                    <option value="hatchback">Hatchback</option>
                                    <option value="jeep">Jeep</option>
                                    <option value="pickup">Pickup Truck</option>
                                    <option value="sport">Sport Car</option>
                                    <option value="coupe">Coupe</option>
                                    <option value="wagon">Station Wagon</option>
                                    <option value="van">Van</option>
                                    <option value="EV">Electric Vehicle (EV)</option>
                                    <option value="hybrid">Hybrid</option>
                                    <option value="convertible">Convertible</option>
                                </select>
                                @error('jenis')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="kapasitas" class="form-label">Kapasitas Penumpang</label>
                                <input type="text" class="form-control" wire:model="kapasitas" id="kapasitas"
                                    placeholder="e.g., 5">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga per Hari (Rp)</label>
                                <input type="text" class="form-control" wire:model="harga" id="harga"
                                    value="{{ @old('harga') }}" placeholder="e.g., 500000">
                                @error('harga')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Mobil</label>
                        <input type="file" class="form-control" wire:model.live="foto" id="foto" accept="image/jpeg,image/png,image/jpg">
                        @error('foto')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                        <div wire:loading wire:target="foto" class="text-primary small mt-1">
                            <div class="spinner-border spinner-border-sm me-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            Uploading photo...
                        </div>
                        @if ($foto)
                            <div class="mt-2 alert alert-success py-2">
                                <i class="fa fa-check-circle me-2"></i>
                                <small>Photo ready: {{ $foto->getClientOriginalName() }} ({{ round($foto->getSize() / 1024, 2) }} KB)</small>
                            </div>
                        @endif
                        <small class="text-muted">Max 2MB (JPG, PNG, JPEG)</small>
                    </div>
                    <button type="button" wire:click="store" class="btn btn-primary" wire:loading.attr="disabled" wire:target="store">
                        <span wire:loading.remove wire:target="store">Simpan</span>
                        <span wire:loading wire:target="store">Saving...</span>
                    </button>
                    <button type="button" wire:click="$set('addPage', false)" class="btn btn-secondary">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>
