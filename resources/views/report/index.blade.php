<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    {{-- Filter Form --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('report.index') }}" method="get" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="start_date" class="form-label fw-semibold">Dari Tanggal</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label fw-semibold">Sampai Tanggal</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class='bx bx-filter me-1'></i>Tampilkan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards (Hanya untuk Admin/Superadmin) --}}
    @if(Auth::user()->role !== 'Driver')
    <div class="row g-4 mb-4 no-print-hide" id="summary-cards">
        <div class="col-md-3">
            <div class="card shadow-sm border-success h-100">
                <div class="card-body text-center">
                    <p class="text-muted small mb-1">Total Pendapatan Sewa</p>
                    <h3 class="fw-bold text-success">Rp {{ number_format($revenue, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-warning h-100">
                <div class="card-body text-center">
                    <p class="text-muted small mb-1">Biaya Bahan Bakar</p>
                    <h3 class="fw-bold text-warning">Rp {{ number_format($fuelCost, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-secondary h-100">
                <div class="card-body text-center">
                    <p class="text-muted small mb-1">Biaya Servis/Perawatan</p>
                    <h3 class="fw-bold text-secondary">Rp {{ number_format($maintenanceCost, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-{{ $netProfit >= 0 ? 'primary' : 'danger' }} h-100">
                <div class="card-body text-center">
                    <p class="text-muted small mb-1">Laba / Rugi Bersih</p>
                    <h3 class="fw-bold text-{{ $netProfit >= 0 ? 'primary' : 'danger' }}">
                        Rp {{ number_format($netProfit, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Print header (hidden on screen) --}}
    <div class="d-none d-print-block mb-4">
        <h4 class="fw-bold">Laporan Operasional Rental Kendaraan</h4>
        <p>Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMMM YYYY') }}</strong>
            s.d. <strong>{{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMMM YYYY') }}</strong></p>
        <hr>
        <div class="row">
            <div class="col-3"><strong>Pendapatan:</strong> Rp {{ number_format($revenue, 0, ',', '.') }}</div>
            <div class="col-3"><strong>Biaya BBM:</strong> Rp {{ number_format($fuelCost, 0, ',', '.') }}</div>
            <div class="col-3"><strong>Biaya Servis:</strong> Rp {{ number_format($maintenanceCost, 0, ',', '.') }}</div>
            <div class="col-3"><strong>Laba/Rugi:</strong> Rp {{ number_format($netProfit, 0, ',', '.') }}</div>
        </div>
        <hr>
    </div>
    @endif

    {{-- Rentals Table --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
            <span><i class='bx bx-receipt me-1'></i>Rincian Transaksi Sewa</span>
            <button class="btn btn-outline-primary btn-sm d-print-none" onclick="window.print()">
                <i class='bx bx-printer me-1'></i>Cetak Laporan
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Driver (Penyewa)</th>
                            <th>Kendaraan</th>
                            <th>Tgl Mulai</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rentals as $i => $rental)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $rental->driver->name ?? '-' }}</td>
                                <td>{{ $rental->vehicle->brand ?? '' }} {{ $rental->vehicle->model ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</td>
                                <td>{{ $rental->status }}</td>
                                <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Tidak ada transaksi pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                    @if ($rentals->count() > 0)
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="5" class="text-end">Total Pendapatan:</td>
                                <td>Rp {{ number_format($revenue, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    @if(Auth::user()->role !== 'Driver')
    {{-- Fuel Logs Table --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold"><i class='bx bx-gas-pump me-1'></i>Rincian Biaya Bahan Bakar</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>#</th><th>Tanggal</th><th>Kendaraan</th><th>Liter</th><th>Biaya</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($fuelLogs as $i => $log)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $log->log_date->format('d M Y') }}</td>
                                <td>{{ $log->vehicle->brand ?? '' }} {{ $log->vehicle->model ?? '-' }}</td>
                                <td>{{ $log->liters }} L</td>
                                <td>Rp {{ number_format($log->cost, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Tidak ada log BBM.</td></tr>
                        @endforelse
                    </tbody>
                    @if ($fuelLogs->count() > 0)
                        <tfoot class="table-light fw-bold">
                            <tr><td colspan="4" class="text-end">Total BBM:</td><td>Rp {{ number_format($fuelCost, 0, ',', '.') }}</td></tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- Maintenance Table --}}
    <div class="card shadow-sm">
        <div class="card-header fw-semibold"><i class='bx bx-wrench me-1'></i>Rincian Biaya Perawatan</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>#</th><th>Tgl Selesai</th><th>Kendaraan</th><th>Jenis Servis</th><th>Biaya</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($maintenanceLogs as $i => $log)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $log->completed_date ? \Carbon\Carbon::parse($log->completed_date)->format('d M Y') : '-' }}</td>
                                <td>{{ $log->vehicle->brand ?? '' }} {{ $log->vehicle->model ?? '-' }}</td>
                                <td>{{ $log->service_type }}</td>
                                <td>Rp {{ number_format($log->cost, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Tidak ada data perawatan.</td></tr>
                        @endforelse
                    </tbody>
                    @if ($maintenanceLogs->count() > 0)
                        <tfoot class="table-light fw-bold">
                            <tr><td colspan="4" class="text-end">Total Perawatan:</td><td>Rp {{ number_format($maintenanceCost, 0, ',', '.') }}</td></tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
    @endif

    @push('styles')
        <style>
            @media print {
                aside, nav, .page-header-card, #summary-cards, form, .btn { display: none !important; }
                .d-print-block { display: block !important; }
                .card { border: none !important; box-shadow: none !important; }
                .card-header { background: none !important; font-weight: bold; }
                body { font-size: 12px; }
            }
        </style>
    @endpush

</x-app>
