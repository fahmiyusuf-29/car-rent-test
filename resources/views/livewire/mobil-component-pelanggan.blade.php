<div>
    <!-- Hero Section -->
    <div class="container-fluid pt-4 px-4">
        <div class="bg-gradient rounded p-5 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="text-white mb-3">Find Your Perfect Ride</h2>
                    <p class="text-white mb-4 opacity-75">Choose from our wide selection of quality vehicles at the best prices</p>
                </div>
                <div class="col-lg-4">
                    <div class="input-group input-group-lg">
                        <input type="text" class="form-control" wire:model.live="search" placeholder="Search cars...">
                        <button class="btn btn-light" type="button">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cars Grid -->
    <div class="container-fluid px-4 pb-4">
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            @forelse ($mobil as $data)
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card h-100 shadow-sm border-0" style="transition: transform 0.3s; cursor: pointer;"
                         onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'"
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'">

                        <!-- Car Image -->
                        @if($data->foto)
                            <img src="{{ asset('storage/mobil/' . $data->foto) }}"
                                 class="card-img-top"
                                 style="height: 220px; object-fit: cover; display: block;"
                                 alt="{{ $data->merk }}"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="card-img-top align-items-center justify-content-center"
                                 style="height: 220px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: none;">
                                <div class="text-center text-white">
                                    <h3>{{ $data->merk }}</h3>
                                    <h5>{{ $data->model }}</h5>
                                    <small>{{ $data->year }}</small>
                                </div>
                            </div>
                        @else
                            <div class="card-img-top d-flex align-items-center justify-content-center"
                                 style="height: 220px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <div class="text-center text-white">
                                    <h3>{{ $data->merk }}</h3>
                                    <h5>{{ $data->model }}</h5>
                                    <small>{{ $data->year }}</small>
                                </div>
                            </div>
                        @endif

                        <!-- Badge -->
                        <span class="badge position-absolute top-0 end-0 m-3"
                              style="background: rgba(255,255,255,0.95); color: #667eea; font-size: 0.85em; padding: 0.5em 1em;">
                            {{ strtoupper($data->jenis) }}
                        </span>

                        <div class="card-body">
                            <!-- Car Name -->
                            <h5 class="card-title mb-2">{{ $data->merk }} {{ $data->model }}</h5>
                            <p class="text-muted small mb-3">
                                {{ $data->year }} {{ $data->trim ? '| ' . $data->trim : '' }}
                            </p>

                            <!-- Specifications -->
                            <div class="mb-3">
                                <div class="row g-2 small">
                                    @if($data->transmission)
                                        <div class="col-6">
                                            <i class="fa fa-cog text-primary me-1"></i>
                                            <span>{{ $data->transmission }}</span>
                                        </div>
                                    @endif
                                    @if($data->fuel_type)
                                        <div class="col-6">
                                            <i class="fa fa-gas-pump text-primary me-1"></i>
                                            <span>{{ $data->fuel_type }}</span>
                                        </div>
                                    @endif
                                    @if($data->kapasitas)
                                        <div class="col-6">
                                            <i class="fa fa-users text-primary me-1"></i>
                                            <span>{{ $data->kapasitas }} Seats</span>
                                        </div>
                                    @endif
                                    <div class="col-6">
                                        <i class="fa fa-car text-primary me-1"></i>
                                        <span>{{ $data->nopolisi }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Price & Button -->
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <div>
                                    <small class="text-muted d-block">Per Day</small>
                                    <h5 class="text-success mb-0">Rp {{ number_format($data->harga, 0, ',', '.') }}</h5>
                                </div>
                                <a href="{{ route('sewamobil', $data->id) }}" class="btn btn-primary">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fa fa-car fa-3x text-muted mb-3"></i>
                        <h5>No Cars Available</h5>
                        <p class="text-muted">Please check back later</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $mobil->links() }}
        </div>
    </div>
    @if ($addPage)
        @include('mobil.create')
    @endif
    @if ($editPage)
        @include('mobil.edit')
    @endif
</div>
