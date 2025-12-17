<div>
    <div class="container-fluid pt-4 px-4">
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>My Bookings</h4>
            <span class="badge bg-primary">{{ $transaksi->total() }} Total</span>
        </div>

        <div class="row g-4">
            @forelse ($transaksi as $data)
                <div class="col-lg-6 col-md-12">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <!-- Status Badge -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title mb-1">{{ $data->mobil->merk ?? 'N/A' }} {{ $data->mobil->model ?? '' }}</h5>
                                    <small class="text-muted">{{ $data->mobil->nopolisi }}</small>
                                </div>
                                @if($data->status == 'WAIT')
                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                @elseif($data->status == 'PROSES')
                                    <span class="badge bg-info px-3 py-2">Active</span>
                                @elseif($data->status == 'SELESAI')
                                    <span class="badge bg-success px-3 py-2">Completed</span>
                                @elseif($data->status == 'BATAL')
                                    <span class="badge bg-danger px-3 py-2">Cancelled</span>
                                @endif
                            </div>

                            <!-- Booking Details -->
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-calendar text-primary me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Booking Date</small>
                                            <strong>{{ date('d M Y', strtotime($data->tgl_pesan)) }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-clock text-primary me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Duration</small>
                                            <strong>{{ $data->lama }} Days</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="border-top pt-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Total Amount</span>
                                    <h5 class="text-success mb-0">Rp {{ number_format($data->total, 0, ',', '.') }}</h5>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-grid gap-2">
                                @if($data->status == 'WAIT')
                                    <button class="btn btn-outline-danger"
                                        wire:click="cancelOrder({{ $data->id }})"
                                        wire:confirm="Are you sure you want to cancel this booking?"
                                        title="Cancel Booking">
                                        <i class="fa fa-times-circle me-2"></i>Cancel Booking
                                    </button>
                                @elseif($data->status == 'PROSES' || $data->status == 'SELESAI')
                                    <button class="btn btn-primary" wire:click="invoice({{ $data->id }})" title="Download Invoice">
                                        <i class="fa fa-download me-2"></i>Download Invoice
                                    </button>
                                @elseif($data->status == 'BATAL')
                                    <button class="btn btn-secondary" disabled>
                                        <i class="fa fa-ban me-2"></i>Booking Cancelled
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fa fa-calendar-times fa-4x text-muted mb-3"></i>
                            <h5>No Bookings Yet</h5>
                            <p class="text-muted mb-4">You haven't made any car bookings yet</p>
                            <a href="{{ route('home-pelanggan') }}" class="btn btn-primary">
                                <i class="fa fa-car me-2"></i>Browse Cars
                            </a>
                        </div>
                    </div>
                </div>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $transaksi->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
