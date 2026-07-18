<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container-fluid py-3">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Pesanan Saya</h5>
                <p class="text-muted mb-0">Riwayat pemesanan kendaraan Anda</p>
            </div>
            <a href="{{ route('driver.vehicles') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Pesan Kendaraan Baru
            </a>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-bottom">
                <ul class="nav nav-tabs card-header-tabs">
                    @php
                        $tabs = [
                            'all'       => 'Semua',
                            'Pending'   => 'Pending',
                            'Approved'  => 'Disetujui',
                            'Ongoing'   => 'Berjalan',
                            'Completed' => 'Selesai',
                            'Cancelled' => 'Dibatalkan',
                        ];
                        $badgeColors = [
                            'all'       => 'secondary',
                            'Pending'   => 'warning',
                            'Approved'  => 'info',
                            'Ongoing'   => 'primary',
                            'Completed' => 'success',
                            'Cancelled' => 'danger',
                        ];
                    @endphp
                    @foreach ($tabs as $key => $label)
                        <li class="nav-item">
                            <a class="nav-link {{ $activeStatus == $key ? 'active fw-semibold' : '' }}"
                               href="{{ route('driver.my-orders', ['status' => $key]) }}">
                                {{ $label }}
                                <span class="badge bg-{{ $badgeColors[$key] }} ms-1">{{ $counts[$key] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="card-body p-0">
                @if ($rentals->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1"></i>
                        <p class="mt-2">Belum ada pesanan.</p>
                        <a href="{{ route('driver.vehicles') }}" class="btn btn-primary btn-sm">Pesan Sekarang</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kendaraan</th>
                                    <th>Tanggal Sewa</th>
                                    <th>Total Harga</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rentals as $i => $rental)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $rental->vehicle->brand ?? '-' }} {{ $rental->vehicle->model ?? '' }}
                                            </div>
                                            <small class="text-muted">{{ $rental->vehicle->license_plate ?? '' }}</small>
                                        </td>
                                        <td>
                                            <div>{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</div>
                                            <small class="text-muted">
                                                s/d {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}
                                            </small>
                                        </td>
                                        <td class="fw-semibold text-success">
                                            Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            @php
                                                $colors = [
                                                    'Pending'   => 'warning',
                                                    'Approved'  => 'info',
                                                    'Ongoing'   => 'primary',
                                                    'Completed' => 'success',
                                                    'Cancelled' => 'danger',
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $colors[$rental->status] ?? 'secondary' }}">
                                                {{ $rental->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('driver.show-order', $rental) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </div>

</x-app>
