<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('vehicle.index', [
            'title' => 'Armada Kendaraan',
            'vehicles' => Vehicle::with('category')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehicle.create', [
            'title' => 'Tambah Armada Kendaraan',
            'categories' => VehicleCategory::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'category_id' => 'required|exists:vehicle_categories,id',
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'license_plate' => 'required|string|max:20|unique:vehicles,license_plate',
            'year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'color' => 'required|string|max:50',
            'status' => 'required|in:Available,Rented,Maintenance,OutOfService',
            'fuel_type' => 'required|in:Gasoline,Diesel,Electric',
            'current_mileage' => 'required|integer|min:0',
            'last_service_mileage' => 'nullable|integer|min:0',
            'photo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'category_id.required' => 'Kategori kendaraan wajib dipilih',
            'category_id.exists' => 'Kategori kendaraan tidak valid',
            'brand.required' => 'Merek kendaraan wajib diisi',
            'model.required' => 'Model kendaraan wajib diisi',
            'license_plate.required' => 'Nomor polisi wajib diisi',
            'license_plate.unique' => 'Nomor polisi sudah terdaftar',
            'year.required' => 'Tahun kendaraan wajib diisi',
            'color.required' => 'Warna kendaraan wajib diisi',
            'status.required' => 'Status kendaraan wajib dipilih',
            'fuel_type.required' => 'Jenis bahan bakar wajib dipilih',
            'current_mileage.required' => 'Odometer saat ini wajib diisi',
            'photo.image' => 'File foto harus berupa gambar',
            'photo.mimes' => 'Format foto harus png, jpg, atau jpeg',
            'photo.max' => 'Ukuran foto tidak boleh lebih dari 2 MB',
        ]);

        DB::beginTransaction();

        try {
            if ($request->file('photo')) {
                $validate['photo'] = $request->file('photo')->store('img/vehicles', 'public');
            }

            Vehicle::create($validate);

            DB::commit();
            return to_route('vehicle.index')->withSuccess('Kendaraan berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('vehicle.create')->withError('Gagal menambahkan kendaraan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle)
    {
        return view('vehicle.show', [
            'title' => 'Detail Kendaraan',
            'vehicle' => $vehicle->load('category'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicle $vehicle)
    {
        return view('vehicle.edit', [
            'title' => 'Edit Kendaraan',
            'vehicle' => $vehicle,
            'categories' => VehicleCategory::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validate = $request->validate([
            'category_id' => 'required|exists:vehicle_categories,id',
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'license_plate' => 'required|string|max:20|unique:vehicles,license_plate,' . $vehicle->id,
            'year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'color' => 'required|string|max:50',
            'status' => 'required|in:Available,Rented,Maintenance,OutOfService',
            'fuel_type' => 'required|in:Gasoline,Diesel,Electric',
            'current_mileage' => 'required|integer|min:0',
            'last_service_mileage' => 'nullable|integer|min:0',
            'photo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'category_id.required' => 'Kategori kendaraan wajib dipilih',
            'category_id.exists' => 'Kategori kendaraan tidak valid',
            'brand.required' => 'Merek kendaraan wajib diisi',
            'model.required' => 'Model kendaraan wajib diisi',
            'license_plate.required' => 'Nomor polisi wajib diisi',
            'license_plate.unique' => 'Nomor polisi sudah terdaftar',
            'year.required' => 'Tahun kendaraan wajib diisi',
            'color.required' => 'Warna kendaraan wajib diisi',
            'status.required' => 'Status kendaraan wajib dipilih',
            'fuel_type.required' => 'Jenis bahan bakar wajib dipilih',
            'current_mileage.required' => 'Odometer saat ini wajib diisi',
            'photo.image' => 'File foto harus berupa gambar',
            'photo.mimes' => 'Format foto harus png, jpg, atau jpeg',
            'photo.max' => 'Ukuran foto tidak boleh lebih dari 2 MB',
        ]);

        DB::beginTransaction();

        try {
            if ($request->file('photo')) {
                $validate['photo'] = $request->file('photo')->store('img/vehicles', 'public');
                if ($vehicle->photo && Storage::disk('public')->exists($vehicle->photo)) {
                    Storage::disk('public')->delete($vehicle->photo);
                }
            }

            $vehicle->update($validate);

            DB::commit();
            return to_route('vehicle.index')->withSuccess('Kendaraan berhasil diubah');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('vehicle.edit', $vehicle)->withError('Gagal mengubah kendaraan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        DB::beginTransaction();

        try {
            $photo = $vehicle->photo;

            $vehicle->delete();

            if ($photo && Storage::disk('public')->exists($photo)) {
                Storage::disk('public')->delete($photo);
            }

            DB::commit();
            return to_route('vehicle.index')->withSuccess('Kendaraan berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('vehicle.index')->withError('Gagal menghapus kendaraan: ' . $e->getMessage());
        }
    }
}
