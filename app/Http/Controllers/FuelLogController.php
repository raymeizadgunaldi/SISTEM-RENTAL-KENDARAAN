<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\FuelLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FuelLogController extends Controller
{
    /**
     * Display a listing of fuel logs.
     */
    public function index()
    {
        return view('fuel_log.index', [
            'title' => 'Log Bahan Bakar',
            'fuelLogs' => FuelLog::with(['vehicle', 'driver'])->latest('log_date')->get(),
        ]);
    }

    /**
     * Show the form for creating a new fuel log.
     */
    public function create()
    {
        return view('fuel_log.create', [
            'title' => 'Catat Pengisian BBM',
            'vehicles' => Vehicle::orderBy('brand')->get(),
            'drivers' => Driver::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created fuel log and update vehicle odometer if higher.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'log_date' => 'required|date',
            'liters' => 'required|numeric|min:0.1',
            'cost' => 'required|numeric|min:0',
            'odometer' => 'required|integer|min:0',
            'receipt_image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'vehicle_id.required' => 'Kendaraan wajib dipilih',
            'log_date.required' => 'Tanggal pengisian wajib diisi',
            'liters.required' => 'Jumlah liter wajib diisi',
            'liters.min' => 'Jumlah liter harus lebih dari 0',
            'cost.required' => 'Total biaya wajib diisi',
            'odometer.required' => 'Odometer wajib diisi',
            'receipt_image.image' => 'File harus berupa gambar',
            'receipt_image.mimes' => 'Format foto harus png, jpg, atau jpeg',
            'receipt_image.max' => 'Ukuran foto tidak boleh lebih dari 2 MB',
        ]);

        DB::beginTransaction();

        try {
            if ($request->file('receipt_image')) {
                $validate['receipt_image_path'] = $request->file('receipt_image')
                    ->store('img/fuel_logs', 'public');
            }

            FuelLog::create($validate);

            // Update vehicle current_mileage if the logged odometer is higher
            $vehicle = Vehicle::find($validate['vehicle_id']);
            if ($vehicle && $validate['odometer'] > $vehicle->current_mileage) {
                $vehicle->update(['current_mileage' => $validate['odometer']]);
            }

            DB::commit();
            return to_route('fuel-log.index')->withSuccess('Log BBM berhasil dicatat');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('fuel-log.create')->withError('Gagal mencatat log BBM: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified fuel log with consumption analysis.
     */
    public function show(FuelLog $fuelLog)
    {
        // Previous log for the same vehicle to calculate km/L efficiency
        $previousLog = FuelLog::where('vehicle_id', $fuelLog->vehicle_id)
            ->where('id', '<', $fuelLog->id)
            ->orderBy('id', 'desc')
            ->first();

        $kmTraveled = $previousLog ? ($fuelLog->odometer - $previousLog->odometer) : null;
        $efficiency = ($kmTraveled && $fuelLog->liters > 0)
            ? round($kmTraveled / $fuelLog->liters, 2)
            : null;

        return view('fuel_log.show', [
            'title' => 'Detail Log BBM',
            'fuelLog' => $fuelLog->load(['vehicle', 'driver']),
            'kmTraveled' => $kmTraveled,
            'efficiency' => $efficiency,
        ]);
    }

    /**
     * Show the form for editing the specified fuel log.
     */
    public function edit(FuelLog $fuelLog)
    {
        return view('fuel_log.edit', [
            'title' => 'Edit Log BBM',
            'fuelLog' => $fuelLog,
            'vehicles' => Vehicle::orderBy('brand')->get(),
            'drivers' => Driver::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified fuel log.
     */
    public function update(Request $request, FuelLog $fuelLog)
    {
        $validate = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'log_date' => 'required|date',
            'liters' => 'required|numeric|min:0.1',
            'cost' => 'required|numeric|min:0',
            'odometer' => 'required|integer|min:0',
            'receipt_image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'vehicle_id.required' => 'Kendaraan wajib dipilih',
            'log_date.required' => 'Tanggal pengisian wajib diisi',
            'liters.required' => 'Jumlah liter wajib diisi',
            'cost.required' => 'Total biaya wajib diisi',
            'odometer.required' => 'Odometer wajib diisi',
        ]);

        DB::beginTransaction();

        try {
            if ($request->file('receipt_image')) {
                $validate['receipt_image_path'] = $request->file('receipt_image')
                    ->store('img/fuel_logs', 'public');
                if ($fuelLog->receipt_image_path && Storage::disk('public')->exists($fuelLog->receipt_image_path)) {
                    Storage::disk('public')->delete($fuelLog->receipt_image_path);
                }
            }

            $fuelLog->update($validate);

            DB::commit();
            return to_route('fuel-log.index')->withSuccess('Log BBM berhasil diubah');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('fuel-log.edit', $fuelLog)->withError('Gagal mengubah log BBM: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified fuel log.
     */
    public function destroy(FuelLog $fuelLog)
    {
        DB::beginTransaction();

        try {
            $path = $fuelLog->receipt_image_path;
            $fuelLog->delete();

            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            DB::commit();
            return to_route('fuel-log.index')->withSuccess('Log BBM berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('fuel-log.index')->withError('Gagal menghapus log BBM: ' . $e->getMessage());
        }
    }
}
