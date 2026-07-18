<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    {{-- Welcome Card --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold mb-3">
                        <i class='bx bx-smile text-primary me-2'></i>
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h3>
                    <p class="text-muted mb-0">
                        Anda login sebagai <span class="badge bg-primary">{{ Auth::user()->role }}</span>
                    </p>
                    <p class="text-muted mt-2">
                        <i class='bx bx-time-five me-1'></i>
                        {{ now()->isoFormat('dddd, D MMMM YYYY - HH:mm') }}
                    </p>
                </div>
                <div class="col-md-4 text-center">
                    <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('niceadmin/img/noprofil.png') }}"
                        alt="Avatar" class="img-fluid rounded-circle border border-3 border-primary"
                        style="max-width: 150px;">
                </div>
            </div>
        </div>
    </div>

    {{-- KPI Widgets --}}
    <div class="row g-4 mb-4">
        {{-- Total Armada --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1 small">Total Armada</p>
                            <h2 class="fw-bold mb-0">{{ $totalVehicles }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class='bx bx-car fs-2 text-primary'></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-primary bg-opacity-10 border-0 py-2">
                    <small class="text-primary fw-semibold">
                        <a href="{{ route('vehicle.index') }}" class="text-primary text-decoration-none">
                            <i class='bx bx-link me-1'></i>Lihat Armada
                        </a>
                    </small>
                </div>
            </div>
        </div>

        {{-- Sewa Aktif --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1 small">Sewa Aktif</p>
                            <h2 class="fw-bold mb-0">{{ $activeRentals }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class='bx bx-receipt fs-2 text-success'></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-success bg-opacity-10 border-0 py-2">
                    <small class="text-success fw-semibold">
                        <a href="{{ route('rental.index') }}" class="text-success text-decoration-none">
                            <i class='bx bx-link me-1'></i>Lihat Sewa
                        </a>
                    </small>
                </div>
            </div>
        </div>

        {{-- Total Pendapatan --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1 small">Pendapatan</p>
                            <h2 class="fw-bold mb-0 fs-4">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class='bx bx-money fs-2 text-warning'></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-warning bg-opacity-10 border-0 py-2">
                    <small class="text-warning fw-semibold">
                        <a href="{{ route('payment.index', ['status' => 'Paid']) }}" class="text-warning text-decoration-none">
                            <i class='bx bx-link me-1'></i>Lihat Pembayaran
                        </a>
                    </small>
                </div>
            </div>
        </div>

        {{-- Total Driver --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1 small">Total Driver</p>
                            <h2 class="fw-bold mb-0">{{ $totalDrivers }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class='bx bx-group fs-2 text-info'></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-info bg-opacity-10 border-0 py-2">
                    <small class="text-info fw-semibold">
                        <a href="{{ route('driver.index') }}" class="text-info text-decoration-none">
                            <i class='bx bx-link me-1'></i>Lihat Driver
                        </a>
                    </small>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="row g-4 mb-4">

        {{-- Fleet Status Donut Chart --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold"><i class='bx bx-pie-chart me-1'></i>Status Armada</div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="fleetChart" style="max-height: 280px;"></canvas>
                </div>
            </div>
        </div>

        {{-- Revenue vs Expense Bar Chart --}}
        <div class="col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold"><i class='bx bx-bar-chart me-1'></i>Tren Pendapatan vs Pengeluaran (6 Bulan)</span>
                    <a href="{{ route('report.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class='bx bx-file me-1'></i>Laporan Lengkap
                    </a>
                </div>
                <div class="card-body">
                    <canvas id="financeChart" style="max-height: 280px;"></canvas>
                </div>
            </div>
        </div>

    </div>

    {{-- Latest Rentals Table --}}
    <div class="card shadow-sm">
        <div class="card-header fw-semibold"><i class='bx bx-list-ul me-1'></i>5 Transaksi Sewa Terbaru</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Driver (Penyewa)</th>
                            <th>Kendaraan</th>
                            <th>Tgl Mulai</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestRentals as $rental)
                            @php
                                $statusColors = ['Pending' => 'warning text-dark', 'Approved' => 'info', 'Ongoing' => 'primary', 'Completed' => 'success', 'Cancelled' => 'danger'];
                            @endphp
                            <tr>
                                <td><a href="{{ route('rental.show', $rental) }}" class="fw-semibold">#{{ $rental->id }}</a></td>
                                <td>{{ $rental->driver->name ?? '-' }}</td>
                                <td>{{ $rental->vehicle->brand ?? '' }} {{ $rental->vehicle->model ?? '-' }}
                                    <small class="text-muted">({{ $rental->vehicle->license_plate ?? '' }})</small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</td>
                                <td><span class="badge bg-{{ $statusColors[$rental->status] ?? 'secondary' }}">{{ $rental->status }}</span></td>
                                <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
        <script>
            // Fleet Status Donut Chart
            const fleetData = @json($fleetStatus);
            const fleetLabels = Object.keys(fleetData);
            const fleetValues = Object.values(fleetData);
            const fleetColors = {
                Available: '#198754', Rented: '#0d6efd', Maintenance: '#ffc107', OutOfService: '#dc3545'
            };

            new Chart(document.getElementById('fleetChart'), {
                type: 'doughnut',
                data: {
                    labels: fleetLabels,
                    datasets: [{
                        data: fleetValues,
                        backgroundColor: fleetLabels.map(l => fleetColors[l] ?? '#6c757d'),
                        borderWidth: 2,
                    }]
                },
                options: {
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });

            // Revenue vs Expense Bar Chart
            const chartLabels = @json($chartLabels);
            const chartRevenue = @json($chartRevenue);
            const chartExpense = @json($chartExpense);

            new Chart(document.getElementById('financeChart'), {
                type: 'bar',
                data: {
                    labels: chartLabels,
                    datasets: [
                        {
                            label: 'Pendapatan (Rp)',
                            data: chartRevenue,
                            backgroundColor: 'rgba(25, 135, 84, 0.7)',
                            borderColor: '#198754',
                            borderWidth: 1,
                        },
                        {
                            label: 'Pengeluaran (Rp)',
                            data: chartExpense,
                            backgroundColor: 'rgba(220, 53, 69, 0.7)',
                            borderColor: '#dc3545',
                            borderWidth: 1,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'top' } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: value => 'Rp ' + value.toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        </script>
    @endpush

</x-app>
