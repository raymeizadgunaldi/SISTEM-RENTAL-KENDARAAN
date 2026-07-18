<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container-fluid py-3">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="mb-3">
                    <a href="{{ route('driver.show-order', $rental) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail Pesanan
                    </a>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Ringkasan Pesanan --}}
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-receipt me-2 text-primary"></i>Ringkasan Pesanan</h6>
                        <table class="table table-borderless mb-0 small">
                            <tr>
                                <td class="text-muted" width="40%">Sewa #</td>
                                <td class="fw-semibold">{{ $rental->id }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Kendaraan</td>
                                <td class="fw-semibold">{{ $rental->vehicle->brand }} {{ $rental->vehicle->model }} ({{ $rental->vehicle->license_plate }})</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Periode</td>
                                <td>{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Total Tagihan</td>
                                <td class="fw-bold text-success fs-5">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- Form Upload --}}
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-upload me-2 text-primary"></i>Upload Bukti Pembayaran</h6>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('driver.store-payment', $rental) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold required">Metode Pembayaran</label>
                                <select name="payment_method"
                                    class="form-select @error('payment_method') is-invalid @enderror" required>
                                    <option value="">-- Pilih Metode --</option>
                                    <option value="Bank Transfer" @selected(old('payment_method') == 'Bank Transfer')>Bank Transfer</option>
                                    <option value="Cash" @selected(old('payment_method') == 'Cash')>Cash</option>
                                    <option value="E-Wallet" @selected(old('payment_method') == 'E-Wallet')>E-Wallet</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold required">Jumlah Dibayar (Rp)</label>
                                <input type="number" name="amount"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    value="{{ old('amount', $rental->total_price) }}"
                                    min="1" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold required">Foto Bukti Transfer/Bayar</label>
                                <input type="file" name="payment_proof" id="payment_proof"
                                    class="form-control @error('payment_proof') is-invalid @enderror"
                                    accept="image/png,image/jpg,image/jpeg" required>
                                <div class="form-text">Format: PNG, JPG, JPEG. Maks 2 MB.</div>
                                @error('payment_proof')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                {{-- Preview --}}
                                <div id="img-preview" class="mt-2 d-none">
                                    <img id="preview-img" src="" alt="Preview" class="img-thumbnail" style="max-height:200px;">
                                </div>
                            </div>

                            <div class="alert alert-info small">
                                <i class="bi bi-info-circle me-1"></i>
                                Setelah mengirim bukti bayar, Admin akan memverifikasi dan mengirimkan konfirmasi kepada Anda.
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('driver.show-order', $rental) }}" class="btn btn-outline-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send me-1"></i> Kirim Bukti Bayar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('payment_proof').addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('preview-img').src = e.target.result;
                    document.getElementById('img-preview').classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
    @endpush

</x-app>
