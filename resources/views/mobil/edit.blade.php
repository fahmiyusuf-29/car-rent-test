<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-12">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Edit Mobil</h6>
                <form>
                    <div class="mb-3">
                        <label for="nopolisi" class="form-label">Nomor Polisi</label>
                        <input type="text" class="form-control" wire:model="nopolisi" id="nopolisi"
                            value="{{ @old('nopolisi') }}">
                        @error('nopolisi')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="merk" class="form-label">Merk</label>
                                <input type="text" class="form-control" wire:model="merk" id="merk"
                                    value="{{ @old('merk') }}">
                                @error('merk')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="model" class="form-label">Model</label>
                                <input type="text" class="form-control" wire:model="model" id="model">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="year" class="form-label">Year</label>
                                <input type="text" class="form-control" wire:model="year" id="year">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="trim" class="form-label">Trim</label>
                                <input type="text" class="form-control" wire:model="trim" id="trim">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="engine" class="form-label">Engine</label>
                                <input type="text" class="form-control" wire:model="engine" id="engine">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="transmission" class="form-label">Transmission</label>
                                <input type="text" class="form-control" wire:model="transmission" id="transmission">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="fuel_type" class="form-label">Fuel Type</label>
                                <input type="text" class="form-control" wire:model="fuel_type" id="fuel_type">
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
                                <label for="kapasitas" class="form-label">Kapasitas</label>
                                <input type="text" class="form-control" wire:model="kapasitas" id="kapasitas">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga per Hari (Rp)</label>
                                <input type="text" class="form-control" wire:model="harga" id="harga"
                                    value="{{ @old('harga') }}">
                                @error('harga')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Mobil</label>
                        <input type="file" class="form-control" wire:model="foto" id="foto"
                            value="{{ @old('foto') }}">
                        @error('foto')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="button" wire:click="update()" class="btn btn-primary">Update</button>
                    <button type="button" wire:click="$set('editPage', false)" class="btn btn-secondary">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>
