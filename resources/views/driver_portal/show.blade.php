<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container-fluid py-3">

        <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <a href="{{ route('driver.my-orders') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pesanan
            </a>
            @if ($rental->status == 'Pending' && $rental->payments->isEmpty())
                <a href="{{ route('driver.upload-payment', $rental) }}" class="btn btn-success">
                    <i class="bi bi-upload me-1"></i> Upload Bukti Pembayaran
                </a>
            @elseif ($rental->payments->isNotEmpty())
                <span class="badge bg-info fs-6 px-3 py-2">
                    <i class="bi bi-clock me-1"></i> Bukti Bayar Sudah Dikirim
                </span>
            @endif
        </div>

        @php
            $colors = [
                'Pending'   => 'warning',
                'Approved'  => 'info',
                'Ongoing'   => 'primary',
                'Completed' => 'success',
                'Cancelled' => 'danger',
            ];
            $statusColor = $colors[$rental->status] ?? 'secondary';
        @endphp

        <div class="row g-4">

            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-3"
                     style="border-left: 4px solid var(--bs-{{ $statusColor }}) !important;">
                    <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h6 class="fw-bold mb-1">Pesanan #{{ $rental->id }}</h6>
                            <p class="text-muted mb-0 small">
                                Dibuat: {{ \Carbon\Carbon::parse($rental->booking_date)->format('d M Y, H:i') }}
                            </p>
                        </div>
                        <span class="badge bg-{{ $statusColor }} fs-6 px-3 py-2">{{ $rental->status }}</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-header bg-white fw-semibold border-bottom">
                        <i class="bi bi-car-front me-2 text-primary"></i>Informasi Kendaraan
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0 small">
                            <tr>
                                <td class="text-muted" width="40%">Kategori</td>
                                <td class="fw-semibold">{{ $rental->vehicle->category->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Merek / Model</td>
                                <td class="fw-semibold">{{ $rental->vehicle->brand }} {{ $rental->vehicle->model }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Plat Nomor</td>
                                <td class="fw-semibold">{{ $rental->vehicle->license_plate }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tahun</td>
                                <td>{{ $rental->vehicle->year }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-header bg-white fw-semibold border-bottom">
                        <i class="bi bi-calendar-range me-2 text-primary"></i>Detail Sewa
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0 small">
                            <tr>
                                <td class="text-muted" width="40%">Tanggal Mulai</td>
                                <td class="fw-semibold">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggal Selesai</td>
                                <td class="fw-semibold">{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Durasi</td>
                                <td>{{ \Carbon\Carbon::parse($rental->start_date)->diffInDays($rental->end_date) }} hari</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Total Harga</td>
                                <td class="fw-bold text-success fs-6">
                                    Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body">
                        @if ($rental->status == 'Pending')
                            <div class="alert alert-warning mb-0">
                                <i class="bi bi-hourglass-split me-2"></i>
                                <strong>Menunggu Persetujuan Admin.</strong>
                                Pesanan Anda sedang diproses oleh Admin.
                            </div>
                        @elseif ($rental->status == 'Approved')
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-check-circle me-2"></i>
                                <strong>Pesanan Disetujui!</strong>
                                Kendaraan siap diambil. Silakan hubungi Admin untuk proses serah terima.
                            </div>
                        @elseif ($rental->status == 'Ongoing')
                            <div class="alert alert-primary mb-0">
                                <i class="bi bi-car-front-fill me-2"></i>
                                <strong>Sewa Sedang Berjalan.</strong>
                                Kembalikan kendaraan sesuai jadwal: {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}.
                            </div>
                        @elseif ($rental->status == 'Completed')
                            <div class="alert alert-success mb-0">
                                <i class="bi bi-check-all me-2"></i>
                                <strong>Sewa Selesai.</strong>
                                Terima kasih telah menggunakan layanan kami!
                            </div>
                        @elseif ($rental->status == 'Cancelled')
                            <div class="alert alert-danger mb-0">
                                <i class="bi bi-x-circle me-2"></i>
                                <strong>Pesanan Dibatalkan.</strong>
                                Silakan buat pesanan baru jika masih membutuhkan kendaraan.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app>
