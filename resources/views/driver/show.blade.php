<div class="list-group list-group-flush">
    <div class="list-group-item px-0 border-0">
        <div class="row">
            <div class="col-4 text-muted"><i class='bx bx-user me-2'></i>Nama Lengkap</div>
            <div class="col-8 fw-semibold">{{ $driver->name }}</div>
        </div>
    </div>
    <div class="list-group-item px-0 border-0">
        <div class="row">
            <div class="col-4 text-muted"><i class='bx bx-envelope me-2'></i>Email Akun</div>
            <div class="col-8">{{ $driver->user->email ?? '-' }}</div>
        </div>
    </div>
    <div class="list-group-item px-0 border-0">
        <div class="row">
            <div class="col-4 text-muted"><i class='bx bx-phone me-2'></i>No. Telepon</div>
            <div class="col-8">{{ $driver->phone }}</div>
        </div>
    </div>
    <div class="list-group-item px-0 border-0">
        <div class="row">
            <div class="col-4 text-muted"><i class='bx bx-id-card me-2'></i>NIK</div>
            <div class="col-8 fw-semibold">{{ $driver->nik ?? '-' }}</div>
        </div>
    </div>
    <div class="list-group-item px-0 border-0">
        <div class="row">
            <div class="col-4 text-muted"><i class='bx bx-home me-2'></i>Alamat</div>
            <div class="col-8">{{ $driver->address ?? '-' }}</div>
        </div>
    </div>
    <div class="list-group-item px-0 border-0">
        <div class="row">
            <div class="col-4 text-muted"><i class='bx bx-card me-2'></i>Nomor SIM</div>
            <div class="col-8"><code class="fs-6">{{ $driver->sim_number }}</code></div>
        </div>
    </div>
    <div class="list-group-item px-0 border-0">
        <div class="row">
            <div class="col-4 text-muted"><i class='bx bx-category me-2'></i>Jenis SIM</div>
            <div class="col-8"><span class="badge bg-secondary">SIM {{ $driver->sim_type }}</span></div>
        </div>
    </div>
    <div class="list-group-item px-0 border-0">
        <div class="row">
            <div class="col-4 text-muted"><i class='bx bx-loader-circle me-2'></i>Status</div>
            <div class="col-8">
                @if ($driver->status == 'Available')
                    <span class="badge bg-success">Tersedia</span>
                @elseif ($driver->status == 'OnTrip')
                    <span class="badge bg-primary">Sedang Bertugas</span>
                @else
                    <span class="badge bg-danger">Tidak Aktif</span>
                @endif
            </div>
        </div>
    </div>
    <div class="list-group-item px-0 border-0">
        <div class="row">
            <div class="col-4 text-muted"><i class='bx bx-calendar-plus me-2'></i>Terdaftar</div>
            <div class="col-8">
                {{ $driver->created_at->diffForHumans() }}
                <small class="text-muted d-block">{{ $driver->created_at->format('d M Y, H:i') }}</small>
            </div>
        </div>
    </div>
</div>
