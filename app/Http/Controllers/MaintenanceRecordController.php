<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRecord;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaintenanceRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'Scheduled');
        $validStatuses = ['Scheduled', 'InProgress', 'Completed'];

        if (! in_array($status, $validStatuses)) {
            $status = 'Scheduled';
        }

        $records = MaintenanceRecord::with('vehicle')
            ->where('status', $status)
            ->latest('scheduled_date')
            ->get();

        $counts = [];
        foreach ($validStatuses as $s) {
            $counts[$s] = MaintenanceRecord::where('status', $s)->count();
        }

        return view('maintenance_record.index', [
            'title' => 'Jadwal & Riwayat Perawatan',
            'records' => $records,
            'activeStatus' => $status,
            'counts' => $counts,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('maintenance_record.create', [
            'title' => 'Tambah Jadwal Perawatan',
            'vehicles' => Vehicle::orderBy('brand')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'maintenance_type' => 'required|in:Routine,Repair',
            'description' => 'required|string',
            'scheduled_date' => 'required|date',
            'workshop_name' => 'required|string|max:150',
            'status' => 'required|in:Scheduled,InProgress,Completed',
            'cost' => 'nullable|numeric|min:0',
            'completed_date' => 'nullable|date|after_or_equal:scheduled_date',
        ], [
            'vehicle_id.required' => 'Kendaraan wajib dipilih',
            'maintenance_type.required' => 'Jenis perawatan wajib dipilih',
            'description.required' => 'Deskripsi wajib diisi',
            'scheduled_date.required' => 'Tanggal jadwal wajib diisi',
            'workshop_name.required' => 'Nama bengkel wajib diisi',
        ]);

        DB::beginTransaction();

        try {
            $vehicle = Vehicle::findOrFail($validate['vehicle_id']);

            if ($validate['status'] === 'InProgress') {
                $vehicle->update(['status' => 'Maintenance']);
            } elseif ($validate['status'] === 'Completed') {
                if (empty($validate['completed_date'])) {
                    return back()->withInput()->withError('Tanggal selesai wajib diisi untuk status Completed');
                }
                $vehicle->update([
                    'status' => 'Available',
                    'last_service_mileage' => $vehicle->current_mileage,
                ]);
            }

            MaintenanceRecord::create($validate);

            DB::commit();
            return to_route('maintenance-record.index', ['status' => $validate['status']])
                ->withSuccess('Perawatan berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withError('Gagal menambahkan perawatan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(MaintenanceRecord $maintenanceRecord)
    {
        return view('maintenance_record.show', [
            'title' => 'Detail Perawatan #' . $maintenanceRecord->id,
            'record' => $maintenanceRecord->load('vehicle'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MaintenanceRecord $maintenanceRecord)
    {
        return view('maintenance_record.edit', [
            'title' => 'Edit Perawatan',
            'record' => $maintenanceRecord,
            'vehicles' => Vehicle::orderBy('brand')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MaintenanceRecord $maintenanceRecord)
    {
        $validate = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'maintenance_type' => 'required|in:Routine,Repair',
            'description' => 'required|string',
            'scheduled_date' => 'required|date',
            'workshop_name' => 'required|string|max:150',
            'status' => 'required|in:Scheduled,InProgress,Completed',
            'cost' => 'nullable|numeric|min:0',
            'completed_date' => 'nullable|date|after_or_equal:scheduled_date',
        ], [
            'vehicle_id.required' => 'Kendaraan wajib dipilih',
            'maintenance_type.required' => 'Jenis perawatan wajib dipilih',
            'description.required' => 'Deskripsi wajib diisi',
            'scheduled_date.required' => 'Tanggal jadwal wajib diisi',
            'workshop_name.required' => 'Nama bengkel wajib diisi',
        ]);

        DB::beginTransaction();

        try {
            $vehicle = Vehicle::findOrFail($validate['vehicle_id']);

            // Status transitions logic
            if ($validate['status'] !== $maintenanceRecord->status) {
                if ($validate['status'] === 'InProgress') {
                    $vehicle->update(['status' => 'Maintenance']);
                } elseif ($validate['status'] === 'Completed') {
                    if (empty($validate['completed_date'])) {
                        return back()->withInput()->withError('Tanggal selesai wajib diisi untuk status Completed');
                    }
                    $vehicle->update([
                        'status' => 'Available',
                        'last_service_mileage' => $vehicle->current_mileage,
                    ]);
                } elseif ($validate['status'] === 'Scheduled') {
                    $vehicle->update(['status' => 'Available']);
                }
            }

            $maintenanceRecord->update($validate);

            DB::commit();
            return to_route('maintenance-record.show', $maintenanceRecord)->withSuccess('Perawatan berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withError('Gagal memperbarui perawatan: ' . $e->getMessage());
        }
    }

    /**
     * Start maintenance: Scheduled -> InProgress
     */
    public function start(MaintenanceRecord $maintenanceRecord)
    {
        if ($maintenanceRecord->status !== 'Scheduled') {
            return back()->withError('Perawatan harus berstatus Scheduled untuk dapat dimulai.');
        }

        DB::beginTransaction();

        try {
            $maintenanceRecord->update(['status' => 'InProgress']);
            $maintenanceRecord->vehicle->update(['status' => 'Maintenance']);

            DB::commit();
            return to_route('maintenance-record.show', $maintenanceRecord)->withSuccess('Perawatan telah dimulai.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal memulai perawatan: ' . $e->getMessage());
        }
    }

    /**
     * Complete maintenance: InProgress -> Completed
     */
    public function complete(Request $request, MaintenanceRecord $maintenanceRecord)
    {
        if ($maintenanceRecord->status !== 'InProgress') {
            return back()->withError('Perawatan harus berstatus InProgress untuk dapat diselesaikan.');
        }

        $request->validate([
            'cost' => 'required|numeric|min:0',
            'completed_date' => 'required|date|after_or_equal:' . $maintenanceRecord->scheduled_date->format('Y-m-d'),
        ], [
            'cost.required' => 'Biaya akhir wajib diisi',
            'completed_date.required' => 'Tanggal selesai wajib diisi',
            'completed_date.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal jadwal',
        ]);

        DB::beginTransaction();

        try {
            $maintenanceRecord->update([
                'status' => 'Completed',
                'cost' => $request->cost,
                'completed_date' => $request->completed_date,
            ]);

            $maintenanceRecord->vehicle->update([
                'status' => 'Available',
                'last_service_mileage' => $maintenanceRecord->vehicle->current_mileage,
            ]);

            DB::commit();
            return to_route('maintenance-record.show', $maintenanceRecord)->withSuccess('Perawatan selesai dan status kendaraan terupdate.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal menyelesaikan perawatan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MaintenanceRecord $maintenanceRecord)
    {
        DB::beginTransaction();

        try {
            $maintenanceRecord->delete();

            DB::commit();
            return to_route('maintenance-record.index')->withSuccess('Log perawatan berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('maintenance-record.index')->withError('Gagal menghapus log perawatan: ' . $e->getMessage());
        }
    }
}
