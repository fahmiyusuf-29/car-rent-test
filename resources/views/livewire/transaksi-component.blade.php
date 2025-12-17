<div>
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    @if (session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session()->has('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif
                    <h6 class="mb-4">Data Mobil</h6>
                    <div class="row">
                        @forelse ($mobil as $data)
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div style="height: 200px; width: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; text-align: center; padding: 20px; font-size: 18px;">
                                        {{ $data->merk }}<br>{{ $data->model ?? $data->jenis }}
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $data->merk }} {{ $data->model ?? $data->jenis }}</h5>
                                        @if($data->year)
                                            <p class="text-muted mb-0">{{ $data->year }}</p>
                                        @endif
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">Rp {{ number_format($data->harga, 0, ',', '.') }}/hari</li>
                                        <li class="list-group-item">{{ $data->kapasitas }} orang</li>
                                        <li class="list-group-item">{{ $data->nopolisi }}</li>
                                    </ul>
                                    <div class="card-body">
                                        <button wire:click="create({{ $data->id }},{{ $data->harga }})"
                                            class="btn btn-success w-100">Pilih Mobil</button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    <h5>Belum ada mobil tersedia</h5>
                                    <p>Silahkan tambahkan mobil terlebih dahulu di menu Mobil</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    {{ $mobil->links() }}
                </div>
            </div>
        </div>
    </div>
    @if ($addPage)
        @include('transaksi.create')
    @endif

</div>
