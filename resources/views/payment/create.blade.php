<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <div class="alert alert-info">
            <i class='bx bx-info-circle me-2'></i>
            Upload bukti transfer Anda di sini. Admin akan memverifikasi dan mengubah status sewa Anda menjadi <strong>Approved</strong>.
        </div>

        <form action="{{ route('payment.store') }}" method="post" enctype="multipart/form-data" class="form">
            @csrf

            <div class="row g-3">

                <div class="col-md-12">
                    <label for="rental_id" class="form-label required">Pilih Transaksi Sewa</label>
                    <select class="form-select select2-default @error('rental_id') is-invalid @enderror"
                        id="rental_id" name="rental_id" required>
                        <option value="">-- Pilih Sewa yang Akan Dibayar --</option>
                        @foreach ($rentals as $rental)
                            <option value="{{ $rental->id }}"
                                data-amount="{{ $rental->total_price }}"
                                @selected(old('rental_id', $selectedRentalId) == $rental->id)>
                                Sewa #{{ $rental->id }} — {{ $rental->driver->name ?? '-' }}
                                ({{ $rental->vehicle->brand ?? '' }} {{ $rental->vehicle->model ?? '' }})
                                — Total: Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @error('rental_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="payment_method" class="form-label required">Metode Pembayaran</label>
                    <select class="form-select select2-default @error('payment_method') is-invalid @enderror"
                        id="payment_method" name="payment_method" required>
                        <option value="Bank Transfer" @selected(old('payment_method') == 'Bank Transfer')>Bank Transfer</option>
                        <option value="Cash" @selected(old('payment_method') == 'Cash')>Cash</option>
                        <option value="E-Wallet" @selected(old('payment_method') == 'E-Wallet')>E-Wallet (GoPay/OVO/Dana)</option>
                    </select>
                    @error('payment_method')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="amount" class="form-label required">Jumlah Pembayaran (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input class="form-control @error('amount') is-invalid @enderror" type="number"
                            id="amount" name="amount" required value="{{ old('amount') }}" min="1" step="1000"
                            placeholder="Diisi otomatis atau manual">
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="payment_proof" class="form-label required">Foto Bukti Bayar</label>
                    <input class="form-control @error('payment_proof') is-invalid @enderror" type="file"
                        id="payment_proof" name="payment_proof" accept="image/*" required>
                    @error('payment_proof')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <img src="" alt="Preview" class="mt-2 rounded d-none" id="proof-preview" style="max-height: 180px; object-fit: contain;">
                </div>

            </div>

            <div class="text-end mt-3">
                <a href="{{ route('payment.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Upload & Kirim</button>
            </div>

        </form>

    </div>

    @push('scripts')
        <script>
            // Auto-fill amount from selected rental
            document.getElementById('rental_id').addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];
                const amount = selected.dataset.amount;
                if (amount) {
                    document.getElementById('amount').value = amount;
                }
            });

            // Trigger on load if pre-selected
            const rentalSelect = document.getElementById('rental_id');
            if (rentalSelect.value) {
                rentalSelect.dispatchEvent(new Event('change'));
            }

            // Preview payment proof image
            document.getElementById('payment_proof').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        const img = document.getElementById('proof-preview');
                        img.src = e.target.result;
                        img.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>
    @endpush

</x-app>
