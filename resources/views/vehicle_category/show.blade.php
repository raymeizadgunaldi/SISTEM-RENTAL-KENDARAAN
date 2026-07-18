<div class="row g-3">
    <div class="col-md-12">
        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-category me-2'></i>Nama Kategori</div>
                    <div class="col-8 fw-semibold">{{ $category->name }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-hash me-2'></i>Slug</div>
                    <div class="col-8"><span class="badge bg-secondary">{{ $category->slug }}</span></div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-money me-2'></i>Tarif Dasar / Hari</div>
                    <div class="col-8 fw-semibold text-success">Rp {{ number_format($category->base_fare, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-car me-2'></i>Jumlah Armada</div>
                    <div class="col-8"><span class="badge bg-primary">{{ $category->vehicles_count }} Unit</span></div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-info-circle me-2'></i>Deskripsi</div>
                    <div class="col-8">{{ $category->description ?? '-' }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-4 text-muted"><i class='bx bx-calendar-plus me-2'></i>Dibuat</div>
                    <div class="col-8">
                        {{ $category->created_at->diffForHumans() }}
                        <small class="text-muted d-block">{{ $category->created_at->format('d M Y, H:i') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
