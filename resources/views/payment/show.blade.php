<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    @php
        $statusColors = ['Unpaid' => 'warning text-dark', 'Paid' => 'success', 'Refunded' => 'danger'];
        $badge = $statusColors[$payment->status] ?? 'secondary';
    @endphp

    <div class="row g-4">

        {{-- Detail & Bukti Card --}}
        <div class="col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Detail Pembayaran #{{ $payment->id }}</h5>
                    <span class="badge bg-{{ $badge }} fs-6">{{ $payment->status }}</span>
                </div>
                <div class="card-body">

                    {{-- Payment proof image --}}
                    @if ($payment->payment_proof_path)
                        <div class="text-center mb-4">
                            <p class="text-muted mb-2"><i class='bx bx-image me-1'></i>Bukti Pembayaran</p>
                            <a href="{{ asset('storage/' . $payment->payment_proof_path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $payment->payment_proof_path) }}"
                                    alt="Bukti Bayar" class="img-fluid rounded border shadow-sm" style="max-height: 250px; object-fit: contain;">
                            </a>
                            <small class="text-muted d-block mt-1">Klik gambar untuk melihat ukuran penuh</small>
                        </div>
                    @else
                        <div class="alert alert-light text-center border mb-4">
                            <i class='bx bx-image-alt fs-2 text-muted d-block mb-1'></i>
                            Tidak ada bukti pembayaran yang diunggah.
                        </div>
                    @endif

                    <div class="list-group list-group-flush">
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-5 text-muted">Transaksi Sewa</div>
                                <div class="col-7 fw-semibold">
                                    <a href="{{ route('rental.show', $payment->rental) }}">Sewa #{{ $payment->rental_id }}</a>
                                    <span class="badge bg-{{ ['Pending' => 'warning text-dark', 'Approved' => 'info', 'Ongoing' => 'primary', 'Completed' => 'success', 'Cancelled' => 'danger'][$payment->rental->status] ?? 'secondary' }} ms-1">
                                        {{ $payment->rental->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-5 text-muted">Driver (Penyewa)</div>
                                <div class="col-7">{{ $payment->rental->driver->name ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-5 text-muted">Kendaraan</div>
                                <div class="col-7">
                                    {{ $payment->rental->vehicle->brand ?? '' }} {{ $payment->rental->vehicle->model ?? '-' }}
                                    <span class="badge bg-dark ms-1">{{ $payment->rental->vehicle->license_plate ?? '' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-5 text-muted">Metode Bayar</div>
                                <div class="col-7"><span class="badge bg-secondary">{{ $payment->payment_method }}</span></div>
                            </div>
                        </div>
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-5 text-muted">Tanggal Bayar</div>
                                <div class="col-7">{{ $payment->payment_date->format('d M Y, H:i') }}</div>
                            </div>
                        </div>
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-5 text-muted">Total Tagihan</div>
                                <div class="col-7 text-muted small">Rp {{ number_format($payment->rental->total_price, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-5 text-muted">Jumlah Dibayar</div>
                                <div class="col-7 fw-bold fs-5 {{ $payment->amount >= $payment->rental->total_price ? 'text-success' : 'text-danger' }}">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    @if ($payment->amount < $payment->rental->total_price)
                                        <small class="fs-6"><i class='bx bx-error ms-1'></i>Kurang Bayar</small>
                                    @elseif ($payment->amount > $payment->rental->total_price)
                                        <small class="fs-6 text-info"><i class='bx bx-info-circle ms-1'></i>Lebih Bayar</small>
                                    @endif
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
                    <h5 class="card-title mb-0"><i class='bx bx-cog me-2'></i>Tindakan Admin</h5>
                </div>
                <div class="card-body d-grid gap-2">

                    @if ($payment->status === 'Unpaid')
                        <form action="{{ route('payment.verify', $payment) }}" method="post">
                            @csrf @method('patch')
                            <button type="submit" class="btn btn-success w-100"
                                onclick="return confirm('Setujui pembayaran ini? Sewa akan otomatis Approved.')">
                                <i class='bx bx-check-circle me-1'></i>Setujui Pembayaran
                            </button>
                        </form>
                        <form action="{{ route('payment.refund', $payment) }}" method="post">
                            @csrf @method('patch')
                            <button type="submit" class="btn btn-danger w-100 mt-1"
                                onclick="return confirm('Tolak dan refund pembayaran ini? Sewa akan dibatalkan.')">
                                <i class='bx bx-x-circle me-1'></i>Tolak / Refund
                            </button>
                        </form>
                    @elseif ($payment->status === 'Paid')
                        <form action="{{ route('payment.refund', $payment) }}" method="post">
                            @csrf @method('patch')
                            <button type="submit" class="btn btn-danger w-100"
                                onclick="return confirm('Proses refund pembayaran ini? Sewa akan dibatalkan.')">
                                <i class='bx bx-revision me-1'></i>Proses Refund
                            </button>
                        </form>
                        <div class="alert alert-success mt-2 mb-0">
                            <i class='bx bx-check-circle me-2'></i>Pembayaran sudah <strong>terverifikasi</strong>.
                        </div>
                    @elseif ($payment->status === 'Refunded')
                        <div class="alert alert-danger mb-0">
                            <i class='bx bx-info-circle me-2'></i>Pembayaran ini sudah di-<strong>refund</strong>. Sewa dibatalkan.
                        </div>
                    @endif

                    <a href="{{ route('payment.index', ['status' => $payment->status]) }}" class="btn btn-outline-secondary mt-2">
                        <i class='bx bx-arrow-back me-1'></i>Kembali ke Daftar
                    </a>

                </div>
            </div>
        </div>

    </div>

</x-app>
