<?php

namespace App\Http\Controllers;

use App\Models\VehicleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VehicleCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('vehicle_category.index', [
            'title' => 'Kategori Kendaraan',
            'categories' => VehicleCategory::withCount('vehicles')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehicle_category.create', [
            'title' => 'Tambah Kategori Kendaraan',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'base_fare' => 'required|numeric|min:0',
        ], [
            'name.required' => 'Nama kategori wajib diisi',
            'base_fare.required' => 'Tarif dasar wajib diisi',
            'base_fare.numeric' => 'Tarif dasar harus berupa angka',
            'base_fare.min' => 'Tarif dasar tidak boleh negatif',
        ]);

        DB::beginTransaction();

        try {
            $validate['slug'] = Str::slug($validate['name']);
            VehicleCategory::create($validate);

            DB::commit();
            return to_route('vehicle-category.index')->withSuccess('Kategori berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('vehicle-category.create')->withError('Gagal menambahkan kategori: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(VehicleCategory $vehicleCategory)
    {
        return view('vehicle_category.show', [
            'title' => 'Detail Kategori Kendaraan',
            'category' => $vehicleCategory->loadCount('vehicles'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VehicleCategory $vehicleCategory)
    {
        return view('vehicle_category.edit', [
            'title' => 'Edit Kategori Kendaraan',
            'category' => $vehicleCategory,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VehicleCategory $vehicleCategory)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'base_fare' => 'required|numeric|min:0',
        ], [
            'name.required' => 'Nama kategori wajib diisi',
            'base_fare.required' => 'Tarif dasar wajib diisi',
            'base_fare.numeric' => 'Tarif dasar harus berupa angka',
            'base_fare.min' => 'Tarif dasar tidak boleh negatif',
        ]);

        DB::beginTransaction();

        try {
            $validate['slug'] = Str::slug($validate['name']);
            $vehicleCategory->update($validate);

            DB::commit();
            return to_route('vehicle-category.index')->withSuccess('Kategori berhasil diubah');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('vehicle-category.edit', $vehicleCategory)->withError('Gagal mengubah kategori: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleCategory $vehicleCategory)
    {
        DB::beginTransaction();

        try {
            $vehicleCategory->delete();

            DB::commit();
            return to_route('vehicle-category.index')->withSuccess('Kategori berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('vehicle-category.index')->withError('Gagal menghapus kategori: ' . $e->getMessage());
        }
    }
}
