<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <div class="mb-3 d-flex justify-content-between align-items-center">
            <a class="btn btn-primary" href="{{ route('rental.create') }}" role="button">
                <i class='bx bx-plus me-1'></i>Buat Pemesanan
            </a>
            {{-- Status Tabs --}}
            <div class="btn-group" role="group">
                @foreach (['Pending' => 'warning', 'Approved' => 'info', 'Ongoing' => 'primary', 'Completed' => 'success', 'Cancelled' => 'danger'] as $tab => $color)
                    <a href="{{ route('rental.index', ['status' => $tab]) }}"
                        class="btn btn-{{ $activeStatus == $tab ? $color : 'outline-' . $color }} btn-sm">
                        {{ $tab }}
                        <span class="badge bg-dark ms-1">{{ $counts[$tab] ?? 0 }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Driver (Penyewa)</th>
                        <th>Kendaraan</th>
                        <th>Tgl Mulai</th>
                        <th>Tgl Selesai</th>
                        <th>Total Harga</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rentals as $rental)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $rental->driver->name ?? '-' }}</strong>
                                <small class="text-muted d-block">NIK: {{ $rental->driver->nik ?? '-' }}</small>
                                @if ($rental->driver && $rental->driver->user_id && $rental->driver->user_id == $rental->created_by_user_id ?? null)
                                    <span class="badge bg-purple text-white mt-1" style="background:#6f42c1!important;">Pesanan Mandiri</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $rental->vehicle->brand ?? '' }} {{ $rental->vehicle->model ?? '-' }}</strong>
                                <small class="text-muted d-block">{{ $rental->vehicle->license_plate ?? '' }}</small>
                            </td>
                            <td>{{ $rental->start_date->format('d M Y') }}</td>
                            <td>{{ $rental->end_date->format('d M Y') }}</td>
                            <td class="fw-semibold text-success">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if ($rental->payments->isEmpty())
                                    <span class="badge bg-secondary">Belum Ada</span>
                                @else
                                    @php $pay = $rental->payments->first(); @endphp
                                    @if ($pay->status == 'Unpaid')
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-exclamation-circle me-1"></i>Perlu Verifikasi
                                        </span>
                                    @elseif ($pay->status == 'Paid')
                                        <span class="badge bg-success">Lunas ✓</span>
                                    @else
                                        <span class="badge bg-danger">Refunded</span>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @php
                                    $badgeMap = ['Pending' => 'warning text-dark', 'Approved' => 'info', 'Ongoing' => 'primary', 'Completed' => 'success', 'Cancelled' => 'danger'];
                                @endphp
                                <span class="badge bg-{{ $badgeMap[$rental->status] ?? 'secondary' }}">{{ $rental->status }}</span>
                            </td>
                            <td>
                                <a href="{{ route('rental.show', $rental) }}" class="btn btn-info btn-sm">
                                    <i class='bx bx-show'></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class='bx bx-inbox fs-3 d-block mb-2'></i>
                                Tidak ada transaksi berstatus <strong>{{ $activeStatus }}</strong>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</x-app>
