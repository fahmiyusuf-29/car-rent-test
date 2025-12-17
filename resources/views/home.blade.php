@extends('layout.template')
@section('title', 'Home - Rent Car')

@section('content')
    @include('layout.card')

    <!-- Charts and Tables -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <!-- Revenue Chart -->
            <div class="col-sm-12 col-xl-8">
                <div class="bg-light text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Revenue Overview</h6>
                    </div>
                    <canvas id="revenue-chart"></canvas>
                </div>
            </div>

            <!-- Popular Cars -->
            <div class="col-sm-12 col-xl-4">
                <div class="bg-light rounded p-4">
                    <h6 class="mb-4">Most Rented Cars</h6>
                    @forelse($popularCars as $car)
                        <div class="d-flex align-items-center border-bottom py-3">
                            <div class="w-100 ms-3">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-0">{{ $car->mobil->merk ?? 'N/A' }} {{ $car->mobil->model ?? '' }}</h6>
                                    <span class="badge bg-primary">{{ $car->rental_count }}x</span>
                                </div>
                                <small class="text-muted">{{ $car->mobil->nopolisi ?? 'N/A' }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center">No data available</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="col-12">
                <div class="bg-light rounded h-100 p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Recent Transactions</h6>
                        <a href="{{ route('transaksi') }}" class="text-primary">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Customer</th>
                                    <th scope="col">Mobil</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Duration</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTransaksi as $trans)
                                    <tr>
                                        <th scope="row">#{{ str_pad($trans->id, 4, '0', STR_PAD_LEFT) }}</th>
                                        <td>{{ $trans->user->name ?? $trans->nama }}</td>
                                        <td>
                                            <strong>{{ $trans->mobil->merk ?? 'N/A' }} {{ $trans->mobil->model ?? '' }}</strong><br>
                                            <small class="text-muted">{{ $trans->mobil->nopolisi ?? 'N/A' }}</small>
                                        </td>
                                        <td>{{ date('d/m/Y', strtotime($trans->tgl_pesan)) }}</td>
                                        <td>{{ $trans->lama }} hari</td>
                                        <td><strong>Rp {{ number_format($trans->total, 0, ',', '.') }}</strong></td>
                                        <td>
                                            @if($trans->status == 'WAIT')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($trans->status == 'PROSES')
                                                <span class="badge bg-info">On Progress</span>
                                            @elseif($trans->status == 'SELESAI')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($trans->status == 'BATAL')
                                                <span class="badge bg-danger">Cancelled</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <p class="text-muted mb-0">No transactions yet</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Chart Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const revenueChart = document.getElementById('revenue-chart');
            if (revenueChart) {
                const ctx = revenueChart.getContext('2d');
                const monthlyData = @json($monthlyRevenue);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: monthlyData.map(item => item.month),
                        datasets: [{
                            label: 'Revenue',
                            data: monthlyData.map(item => item.revenue),
                            backgroundColor: 'rgba(0, 156, 255, 0.1)',
                            borderColor: 'rgba(0, 156, 255, 1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>

@endsection
