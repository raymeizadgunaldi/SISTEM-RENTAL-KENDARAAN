<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container-fluid py-3">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Kendaraan Tersedia</h5>
                <p class="text-muted mb-0">Pilih kendaraan yang ingin Anda sewa</p>
            </div>
            <a href="{{ route('driver.my-orders') }}" class="btn btn-outline-primary">
                <i class="bi bi-list-check me-1"></i> Pesanan Saya
            </a>
        </div>

        @if ($vehicles->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-car-front fs-1 text-muted"></i>
                <p class="mt-3 text-muted">Tidak ada kendaraan yang tersedia saat ini.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($vehicles as $vehicle)
                    <div class="col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 rounded-3">
                            <div class="rounded-top-3 d-flex align-items-center justify-content-center"
                                style="height:120px; background: linear-gradient(135deg,#4f46e5,#7c3aed);">
                                <i class="bi bi-car-front-fill text-white" style="font-size:3rem;"></i>
                            </div>
                            <div class="card-body">
                                <span class="badge bg-primary-subtle text-primary mb-2">
                                    {{ $vehicle->category->name ?? '-' }}
                                </span>
                                <h6 class="fw-bold mb-0">{{ $vehicle->brand }} {{ $vehicle->model }}</h6>
                                <p class="text-muted small mb-1">{{ $vehicle->license_plate }} &middot; {{ $vehicle->year }}</p>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="text-muted small">Tarif/hari</span>
                                        <p class="fw-bold text-success mb-0">
                                            Rp {{ number_format($vehicle->category->base_fare ?? 0, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <span class="badge bg-success">Tersedia</span>
                                </div>
                                <div class="mt-2 text-muted small">
                                    <i class="bi bi-speedometer2 me-1"></i>
                                    {{ number_format($vehicle->current_mileage, 0, ',', '.') }} km
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 pb-3">
                                <a href="{{ route('driver.create-order', ['vehicle_id' => $vehicle->id]) }}"
                                    class="btn btn-primary w-100">
                                    <i class="bi bi-calendar-check me-1"></i> Pesan Kendaraan
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>

</x-app>
