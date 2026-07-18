<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <div class="alert alert-info">
            <i class='bx bx-info-circle me-2'></i>
            Saat menyimpan, <strong>akun user baru</strong> dengan role <strong>Driver</strong> akan otomatis dibuat menggunakan email dan password yang diisi di sini.
        </div>

        <form action="{{ route('driver.store') }}" method="post" class="form">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label for="name" class="form-label required">Nama Lengkap</label>
                    <input class="form-control @error('name') is-invalid @enderror" type="text" id="name"
                        name="name" required value="{{ old('name') }}" placeholder="Nama lengkap pengemudi">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label required">Email <small class="text-muted">(untuk login akun)</small></label>
                    <input class="form-control @error('email') is-invalid @enderror" type="email" id="email"
                        name="email" required value="{{ old('email') }}" placeholder="email@example.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label required">Password Akun</label>
                    <input class="form-control @error('password') is-invalid @enderror" type="password" id="password"
                        name="password" required placeholder="Minimal 8 karakter" autocomplete="new-password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label required">No. Telepon</label>
                    <input class="form-control @error('phone') is-invalid @enderror" type="text" id="phone"
                        name="phone" required value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="nik" class="form-label required">NIK <small class="text-muted">(16 digit)</small></label>
                    <input class="form-control @error('nik') is-invalid @enderror" type="text" id="nik"
                        name="nik" required value="{{ old('nik') }}" placeholder="Format: 3201xxxxxxxxxxxx" maxlength="16">
                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="address" class="form-label required">Alamat Lengkap</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="address"
                        name="address" rows="3" required placeholder="Alamat lengkap pengemudi">{{ old('address') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="sim_number" class="form-label required">Nomor SIM</label>
                    <input class="form-control @error('sim_number') is-invalid @enderror" type="text" id="sim_number"
                        name="sim_number" required value="{{ old('sim_number') }}" placeholder="cth: SIM-A-001234567">
                    @error('sim_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="sim_type" class="form-label required">Jenis SIM</label>
                    <select class="form-select select2-default @error('sim_type') is-invalid @enderror"
                        id="sim_type" name="sim_type" required>
                        <option value="A" @selected(old('sim_type') == 'A')>SIM A</option>
                        <option value="B1" @selected(old('sim_type') == 'B1')>SIM B1</option>
                        <option value="B2" @selected(old('sim_type') == 'B2')>SIM B2</option>
                    </select>
                    @error('sim_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label required">Status</label>
                    <select class="form-select select2-default @error('status') is-invalid @enderror"
                        id="status" name="status" required>
                        <option value="Available" @selected(old('status') == 'Available')>Tersedia (Available)</option>
                        <option value="OnTrip" @selected(old('status') == 'OnTrip')>Sedang Bertugas (On Trip)</option>
                        <option value="Inactive" @selected(old('status') == 'Inactive')>Tidak Aktif (Inactive)</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="text-end mt-3">
                <a href="{{ route('driver.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan & Buat Akun</button>
            </div>

        </form>

    </div>

</x-app>
