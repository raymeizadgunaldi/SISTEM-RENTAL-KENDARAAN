<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <div class="mb-3 d-flex justify-content-between align-items-center">
            <a class="btn btn-primary" href="{{ route('maintenance-record.create') }}" role="button">
                <i class='bx bx-plus me-1'></i>Jadwalkan Perawatan
            </a>
            {{-- Status Tabs --}}
            <div class="btn-group" role="group">
                @foreach (['Scheduled' => 'info', 'InProgress' => 'warning text-dark', 'Completed' => 'success'] as $tab => $color)
                    <a href="{{ route('maintenance-record.index', ['status' => $tab]) }}"
                        class="btn btn-{{ $activeStatus == $tab ? $color : 'outline-' . $color }} btn-sm">
                        {{ $tab }}
                        <span class="badge bg-dark ms-1">{{ $counts[$tab] ?? 0 }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kendaraan</th>
                        <th>Jenis</th>
                        <th>Deskripsi</th>
                        <th>Bengkel</th>
                        <th>Tgl Jadwal</th>
                        @if ($activeStatus === 'Completed')
                            <th>Tgl Selesai</th>
                            <th>Biaya</th>
                        @endif
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $record->vehicle->brand }} {{ $record->vehicle->model }}</strong>
                                <small class="text-muted d-block">{{ $record->vehicle->license_plate }}</small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $record->maintenance_type === 'Routine' ? 'primary' : 'secondary' }}">
                                    {{ $record->maintenance_type }}
                                </span>
                            </td>
                            <td>{{ Str::limit($record->description, 50) }}</td>
                            <td>{{ $record->workshop_name }}</td>
                            <td>{{ $record->scheduled_date->format('d M Y, H:i') }}</td>
                            @if ($activeStatus === 'Completed')
                                <td>{{ $record->completed_date ? $record->completed_date->format('d M Y, H:i') : '-' }}</td>
                                <td class="text-success fw-semibold">Rp {{ number_format($record->cost, 0, ',', '.') }}</td>
                            @endif
                            <td>
                                @php
                                    $badgeMap = ['Scheduled' => 'info', 'InProgress' => 'warning text-dark', 'Completed' => 'success'];
                                @endphp
                                <span class="badge bg-{{ $badgeMap[$record->status] ?? 'secondary' }}">{{ $record->status }}</span>
                            </td>
                            <td>
                                <a href="{{ route('maintenance-record.show', $record) }}" class="btn btn-info btn-sm">
                                    <i class='bx bx-show'></i>
                                </a>
                                <a href="{{ route('maintenance-record.edit', $record) }}" class="btn btn-warning btn-sm">
                                    <i class='bx bx-edit-alt'></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-route="{{ route('maintenance-record.destroy', $record) }}">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $activeStatus === 'Completed' ? 10 : 8 }}" class="text-center text-muted py-4">
                                <i class='bx bx-wrench fs-3 d-block mb-2'></i>
                                Tidak ada jadwal/riwayat berstatus <strong>{{ $activeStatus }}</strong>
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
