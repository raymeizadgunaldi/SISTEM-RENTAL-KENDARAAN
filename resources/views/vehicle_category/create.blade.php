<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <form action="{{ route('vehicle-category.store') }}" method="post" class="form">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label required">Nama Kategori</label>
                <input class="form-control @error('name') is-invalid @enderror" type="text" id="name"
                    name="name" required value="{{ old('name') }}" placeholder="cth: MPV, SUV, Sedan">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="base_fare" class="form-label required">Tarif Dasar / Hari (Rp)</label>
                <input class="form-control @error('base_fare') is-invalid @enderror" type="number" id="base_fare"
                    name="base_fare" required value="{{ old('base_fare') }}" min="0" step="1000"
                    placeholder="cth: 450000">
                @error('base_fare')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                    name="description" rows="3" placeholder="Deskripsi singkat kategori kendaraan">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-end">
                <a href="{{ route('vehicle-category.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>

</x-app>
