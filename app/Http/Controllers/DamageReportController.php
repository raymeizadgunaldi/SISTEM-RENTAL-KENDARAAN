<?php

namespace App\Http\Controllers;

use App\Models\DamageReport;
use App\Models\Rental;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DamageReportController extends Controller
{
    /**
     * Display a listing of damage reports.
     */
    public function index()
    {
        return view('damage_report.index', [
            'title' => 'Laporan Kerusakan Kendaraan',
            'reports' => DamageReport::with(['vehicle', 'reporter', 'rental'])->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new damage report.
     */
    public function create()
    {
        return view('damage_report.create', [
            'title' => 'Buat Laporan Kerusakan',
            'vehicles' => Vehicle::orderBy('brand')->get(),
            'rentals' => Rental::with(['driver', 'vehicle'])->latest()->get(),
        ]);
    }

    /**
     * Store a newly created damage report.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'rental_id' => 'nullable|exists:rentals,id',
            'description' => 'required|string',
            'severity' => 'required|in:Low,Medium,High',
            'photos.*' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'vehicle_id.required' => 'Kendaraan wajib dipilih',
            'description.required' => 'Deskripsi kerusakan wajib diisi',
            'severity.required' => 'Tingkat keparahan wajib dipilih',
        ]);

        DB::beginTransaction();

        try {
            $photos = [];
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photoFile) {
                    $photos[] = $photoFile->store('img/damage_reports', 'public');
                }
            }

            DamageReport::create([
                'vehicle_id' => $validate['vehicle_id'],
                'rental_id' => $validate['rental_id'],
                'reported_by' => auth()->id(),
                'report_date' => now(),
                'description' => $validate['description'],
                'severity' => $validate['severity'],
                'status' => 'Reported',
                'photos' => $photos,
            ]);

            DB::commit();
            return to_route('damage-report.index')->withSuccess('Laporan kerusakan berhasil dikirim');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withError('Gagal mengirim laporan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified damage report.
     */
    public function show(DamageReport $damageReport)
    {
        return view('damage_report.show', [
            'title' => 'Detail Laporan Kerusakan #' . $damageReport->id,
            'report' => $damageReport->load(['vehicle', 'reporter', 'rental']),
        ]);
    }

    /**
     * Update the status of the damage report (Investigating, Repaired, Ignored).
     */
    public function updateStatus(Request $request, DamageReport $damageReport)
    {
        $request->validate([
            'status' => 'required|in:Reported,Investigating,Repaired,Ignored',
        ]);

        DB::beginTransaction();

        try {
            $oldStatus = $damageReport->status;
            $newStatus = $request->status;

            $damageReport->update(['status' => $newStatus]);

            $vehicle = $damageReport->vehicle;

            // If status is Investigating and severity is High/Medium
            if ($newStatus === 'Investigating') {
                if ($damageReport->severity === 'High') {
                    $vehicle->update(['status' => 'OutOfService']);
                } elseif ($damageReport->severity === 'Medium') {
                    $vehicle->update(['status' => 'Maintenance']);
                }
            }

            // If status is Repaired, restore vehicle to Available
            if ($newStatus === 'Repaired') {
                $vehicle->update(['status' => 'Available']);
            }

            DB::commit();
            return to_route('damage-report.show', $damageReport)->withSuccess('Status laporan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DamageReport $damageReport)
    {
        DB::beginTransaction();

        try {
            $photos = $damageReport->photos;
            $damageReport->delete();

            if (is_array($photos)) {
                foreach ($photos as $photo) {
                    if (Storage::disk('public')->exists($photo)) {
                        Storage::disk('public')->delete($photo);
                    }
                }
            }

            DB::commit();
            return to_route('damage-report.index')->withSuccess('Laporan kerusakan berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('damage-report.index')->withError('Gagal menghapus laporan: ' . $e->getMessage());
        }
    }
}
