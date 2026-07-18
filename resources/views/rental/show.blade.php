<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    @php
        $badgeMap = ['Pending' => 'warning text-dark', 'Approved' => 'info', 'Ongoing' => 'primary', 'Completed' => 'success', 'Cancelled' => 'danger'];
        $badge = $badgeMap[$rental->status] ?? 'secondary';
    @endphp

    <div class="row g-4">

        {{-- Info Card --}}
        <div class="col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Detail Transaksi #{{ $rental->id }}</h5>
                    <span class="badge bg-{{ $badge }} fs-6">{{ $rental->status }}</span>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Driver (Penyewa)</div>
                                <div class="col-8 fw-semibold">
                                    {{ $rental->driver->name ?? '-' }}
                                    <span class="badge bg-secondary ms-1">SIM {{ $rental->driver->sim_type ?? '' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Kendaraan</div>
                                <div class="col-8">
                                    <strong>{{ $rental->vehicle->brand }} {{ $rental->vehicle->model }}</strong>
                                    <span class="badge bg-dark ms-1">{{ $rental->vehicle->license_plate }}</span>
                                    <small class="text-muted d-block">{{ $rental->vehicle->category->name ?? '' }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Tanggal Booking</div>
                                <div class="col-8">{{ $rental->booking_date->format('d M Y, H:i') }}</div>
                            </div>
                        </div>
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Periode Sewa</div>
                                <div class="col-8">
                                    {{ $rental->start_date->format('d M Y') }}
                                    &rarr; {{ $rental->end_date->format('d M Y') }}
                                    <span class="badge bg-info ms-1">{{ $rental->duration_days }} hari</span>
                                </div>
                            </div>
                        </div>
                        @if ($rental->actual_return_date)
                            <div class="list-group-item px-0">
                                <div class="row">
                                    <div class="col-4 text-muted">Tanggal Kembali Aktual</div>
                                    <div class="col-8">{{ $rental->actual_return_date->format('d M Y, H:i') }}</div>
                                </div>
                            </div>
                        @endif
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Odometer Awal</div>
                                <div class="col-8">{{ number_format($rental->start_mileage, 0, ',', '.') }} km</div>
                            </div>
                        </div>
                        @if ($rental->end_mileage)
                            <div class="list-group-item px-0">
                                <div class="row">
                                    <div class="col-4 text-muted">Odometer Akhir</div>
                                    <div class="col-8">{{ number_format($rental->end_mileage, 0, ',', '.') }} km
                                        <small class="text-success ms-1">(+{{ number_format($rental->end_mileage - $rental->start_mileage, 0, ',', '.') }} km)</small>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Total Harga</div>
                                <div class="col-8 fw-bold text-success fs-5">
                                    Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- Action Card --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class='bx bx-cog me-2'></i>Tindakan</h5>
                </div>
                <div class="card-body d-grid gap-2">

                    @if ($rental->status == 'Pending')
                        <form action="{{ route('rental.approve', $rental) }}" method="post">
                            @csrf @method('patch')
                            <button type="submit" class="btn btn-success w-100">
                                <i class='bx bx-check-circle me-1'></i>Approve Pemesanan
                            </button>
                        </form>
                        <form action="{{ route('rental.cancel', $rental) }}" method="post">
                            @csrf @method('patch')
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Batalkan pemesanan ini?')">
                                <i class='bx bx-x-circle me-1'></i>Batalkan
                            </button>
                        </form>
                    @endif

                    @if ($rental->status == 'Approved')
                        <form action="{{ route('rental.checkout', $rental) }}" method="post" class="needs-validation" novalidate>
                            @csrf @method('patch')
                            <div class="mb-2">
                                <label for="start_mileage" class="form-label fw-semibold">Odometer Awal (km)</label>
                                <input type="number" class="form-control" name="start_mileage"
                                    value="{{ $rental->vehicle->current_mileage }}" min="0" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class='bx bx-car me-1'></i>Serahkan Mobil (Checkout)
                            </button>
                        </form>
                        <form action="{{ route('rental.cancel', $rental) }}" method="post">
                            @csrf @method('patch')
                            <button type="submit" class="btn btn-danger w-100 mt-1" onclick="return confirm('Batalkan pemesanan ini?')">
                                <i class='bx bx-x-circle me-1'></i>Batalkan
                            </button>
                        </form>
                    @endif

                    @if ($rental->status == 'Ongoing')
                        <form action="{{ route('rental.checkin', $rental) }}" method="post">
                            @csrf @method('patch')
                            <div class="mb-2">
                                <label for="end_mileage" class="form-label fw-semibold">Odometer Akhir (km)</label>
                                <input type="number" class="form-control" name="end_mileage"
                                    min="{{ $rental->start_mileage }}" required placeholder="Masukkan odometer saat kembali">
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class='bx bx-check-double me-1'></i>Selesaikan Sewa (Check-in)
                            </button>
                        </form>
                    @endif

                    @if (in_array($rental->status, ['Completed', 'Cancelled']))
                        <div class="alert alert-secondary mb-0">
                            <i class='bx bx-info-circle me-2'></i>
                            Transaksi ini sudah <strong>{{ $rental->status }}</strong> dan tidak dapat diubah.
                        </div>
                    @endif

                    <a href="{{ route('rental.index', ['status' => $rental->status]) }}" class="btn btn-outline-secondary">
                        <i class='bx bx-arrow-back me-1'></i>Kembali
                    </a>

                </div>
            </div>
        </div>

    </div>

    {{-- Bukti Pembayaran dari Driver --}}
    @if ($rental->payments->isNotEmpty())
        <div class="row mt-4">
            <div class="col-12">
                @foreach ($rental->payments as $payment)
                    <div class="card shadow-sm border-0 rounded-3
                        {{ $payment->status == 'Unpaid' ? 'border-start border-4 border-warning' : '' }}
                        {{ $payment->status == 'Paid' ? 'border-start border-4 border-success' : '' }}
                        {{ $payment->status == 'Refunded' ? 'border-start border-4 border-danger' : '' }}">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <h6 class="fw-bold mb-0">
                                <i class='bx bx-receipt me-2 text-primary'></i>
                                Bukti Pembayaran dari Driver
                            </h6>
                            @php
                                $payBadge = ['Unpaid' => 'warning text-dark', 'Paid' => 'success', 'Refunded' => 'danger'];
                            @endphp
                            <span class="badge bg-{{ $payBadge[$payment->status] ?? 'secondary' }} fs-6">
                                {{ $payment->status == 'Unpaid' ? 'Menunggu Verifikasi' : $payment->status }}
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row g-4 align-items-start">

                                {{-- Foto Bukti --}}
                                <div class="col-md-5 text-center">
                                    @if ($payment->payment_proof_path)
                                        <a href="{{ asset('storage/' . $payment->payment_proof_path) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $payment->payment_proof_path) }}"
                                                alt="Bukti Bayar"
                                                class="img-fluid rounded border shadow-sm"
                                                style="max-height:250px; object-fit:contain;">
                                        </a>
                                        <small class="text-muted d-block mt-1">Klik untuk perbesar</small>
                                    @endif
                                </div>

                                {{-- Detail Pembayaran --}}
                                <div class="col-md-4">
                                    <table class="table table-borderless small mb-0">
                                        <tr>
                                            <td class="text-muted">Metode</td>
                                            <td class="fw-semibold">{{ $payment->payment_method }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Tanggal Kirim</td>
                                            <td>{{ $payment->payment_date->format('d M Y, H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Total Tagihan</td>
                                            <td class="text-muted">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Jumlah Dibayar</td>
                                            <td class="fw-bold {{ $payment->amount >= $rental->total_price ? 'text-success' : 'text-danger' }} fs-6">
                                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                                @if ($payment->amount < $rental->total_price)
                                                    <span class="badge bg-danger ms-1">Kurang Bayar</span>
                                                @elseif ($payment->amount > $rental->total_price)
                                                    <span class="badge bg-info ms-1">Lebih Bayar</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                {{-- Tombol Tindakan --}}
                                <div class="col-md-3 d-grid gap-2">
                                    @if ($payment->status === 'Unpaid')
                                        <form action="{{ route('payment.verify', $payment) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-success w-100"
                                                onclick="return confirm('Konfirmasi pembayaran lunas? Notifikasi akan dikirim ke Driver.')">
                                                <i class='bx bx-check-circle me-1'></i>
                                                Konfirmasi Lunas
                                            </button>
                                        </form>
                                        <form action="{{ route('payment.refund', $payment) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-outline-danger w-100"
                                                onclick="return confirm('Tolak pembayaran ini? Pesanan akan dibatalkan.')">
                                                <i class='bx bx-x-circle me-1'></i>
                                                Tolak Pembayaran
                                            </button>
                                        </form>
                                    @elseif ($payment->status === 'Paid')
                                        <div class="alert alert-success mb-0">
                                            <i class='bx bx-check-all me-2'></i>
                                            <strong>Sudah Dikonfirmasi Lunas</strong><br>
                                            <small>Notifikasi telah dikirim ke Driver.</small>
                                        </div>
                                    @elseif ($payment->status === 'Refunded')
                                        <div class="alert alert-danger mb-0">
                                            <i class='bx bx-info-circle me-2'></i>
                                            Pembayaran ditolak/direfund.
                                        </div>
                                    @endif
                                    <a href="{{ route('payment.show', $payment) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class='bx bx-link-external me-1'></i> Detail Pembayaran
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        @if ($rental->status == 'Pending')
            <div class="row mt-4">
                <div class="col-12">
                    <div class="alert alert-warning d-flex align-items-center gap-2">
                        <i class='bx bx-time-five fs-4'></i>
                        <div>
                            <strong>Menunggu Bukti Pembayaran dari Driver.</strong>
                            Driver belum mengunggah bukti pembayaran. Anda akan mendapat notifikasi 🔔 setelah Driver mengirim bukti bayar.
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif

</x-app>
