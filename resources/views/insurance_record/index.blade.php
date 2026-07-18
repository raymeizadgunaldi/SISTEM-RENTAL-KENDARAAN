<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    {{-- Alert: Expiring Soon --}}
    @if ($expiringSoon->count() > 0)
        <div class="alert alert-warning alert-dismissible fade show shadow-sm mb-3" role="alert">
            <strong><i class='bx bx-error me-2'></i>Peringatan Asuransi Hampir Kedaluwarsa!</strong>
            <ul class="mb-0 mt-1">
                @foreach ($expiringSoon as $expiring)
                    @php
                        $daysLeft = now()->diffInDays($expiring->end_date, false);
                    @endphp
                    <li>
                        <strong>{{ $expiring->vehicle->brand }} {{ $expiring->vehicle->model }}</strong>
                        ({{ $expiring->vehicle->license_plate }}) — Polis <strong>{{ $expiring->provider_name }}</strong>
                        berakhir pada <strong>{{ $expiring->end_date->format('d M Y') }}</strong>
                        (<span class="text-danger fw-bold">{{ $daysLeft }} hari lagi</span>).
                    </li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-lg p-3">

        <div class="mb-3">
            <a class="btn btn-primary" href="{{ route('insurance-record.create') }}" role="button">
                <i class='bx bx-plus me-1'></i>Tambah Polis Asuransi
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kendaraan</th>
                        <th>Provider</th>
                        <th>Nomor Polis</th>
                        <th>Masa Berlaku</th>
                        <th>Premi</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        @php
                            $daysLeft = now()->diffInDays($record->end_date, false);
                            $nearExpiry = $record->status === 'Active' && $daysLeft <= 30 && $daysLeft >= 0;
                        @endphp
                        <tr class="{{ $nearExpiry ? 'table-warning' : '' }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $record->vehicle->brand }} {{ $record->vehicle->model }}</strong>
                                <small class="text-muted d-block">{{ $record->vehicle->license_plate }}</small>
                            </td>
                            <td>{{ $record->provider_name }}</td>
                            <td><code>{{ $record->policy_number }}</code></td>
                            <td>
                                {{ $record->start_date->format('d M Y') }}
                                <i class='bx bx-right-arrow-alt'></i>
                                {{ $record->end_date->format('d M Y') }}
                                @if ($nearExpiry)
                                    <span class="badge bg-warning text-dark ms-1">{{ $daysLeft }}h lagi</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($record->premium_cost, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $record->status === 'Active' ? 'success' : 'danger' }}">
                                    {{ $record->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('insurance-record.show', $record) }}" class="btn btn-info btn-sm">
                                    <i class='bx bx-show'></i>
                                </a>
                                <a href="{{ route('insurance-record.edit', $record) }}" class="btn btn-warning btn-sm">
                                    <i class='bx bx-edit-alt'></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-route="{{ route('insurance-record.destroy', $record) }}">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class='bx bx-shield-alt-2 fs-3 d-block mb-2'></i>
                                Belum ada data polis asuransi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    @push('scripts')
        <script>
            $('#data-table').on('click', '.btn-delete', function() {
                $('#form-delete').attr('action', $(this).data('route'))
            })
        </script>
    @endpush

</x-app>
