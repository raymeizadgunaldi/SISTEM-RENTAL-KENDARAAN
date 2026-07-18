<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('driver.index', [
            'title' => 'Manajemen Pengemudi',
            'drivers' => Driver::with('user')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('driver.create', [
            'title' => 'Tambah Pengemudi',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|lowercase|unique:users,email',
            'phone' => 'required|string|max:20',
            'sim_number' => 'required|string|max:50',
            'sim_type' => 'required|in:A,B1,B2',
            'nik' => 'required|numeric|digits:16|unique:drivers,nik',
            'address' => 'required|string',
            'status' => 'required|in:Available,OnTrip,Inactive',
            'password' => 'required|min:8',
        ], [
            'name.required' => 'Nama pengemudi wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.unique' => 'Email sudah terdaftar',
            'phone.required' => 'Nomor telepon wajib diisi',
            'sim_number.required' => 'Nomor SIM wajib diisi',
            'sim_type.required' => 'Jenis SIM wajib dipilih',
            'nik.required' => 'NIK wajib diisi',
            'nik.numeric' => 'NIK harus berupa angka',
            'nik.digits' => 'NIK harus 16 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'address.required' => 'Alamat wajib diisi',
            'status.required' => 'Status pengemudi wajib dipilih',
            'password.required' => 'Password akun wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        DB::beginTransaction();

        try {
            // Create user account with Driver role automatically
            $user = User::create([
                'name' => $validate['name'],
                'email' => $validate['email'],
                'password' => Hash::make($validate['password']),
                'role' => 'Driver',
                'email_verified_at' => now(),
            ]);

            Driver::create([
                'user_id' => $user->id,
                'name' => $validate['name'],
                'phone' => $validate['phone'],
                'sim_number' => $validate['sim_number'],
                'sim_type' => $validate['sim_type'],
                'nik' => $validate['nik'],
                'address' => $validate['address'],
                'status' => $validate['status'],
            ]);

            DB::commit();
            return to_route('driver.index')->withSuccess('Pengemudi berhasil ditambahkan dan akun user otomatis dibuat');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('driver.create')->withError('Gagal menambahkan pengemudi: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Driver $driver)
    {
        return view('driver.show', [
            'title' => 'Detail Pengemudi',
            'driver' => $driver->load('user'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Driver $driver)
    {
        return view('driver.edit', [
            'title' => 'Edit Pengemudi',
            'driver' => $driver->load('user'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Driver $driver)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:20',
            'sim_number' => 'required|string|max:50',
            'sim_type' => 'required|in:A,B1,B2',
            'nik' => 'required|numeric|digits:16|unique:drivers,nik,' . $driver->id,
            'address' => 'required|string',
            'status' => 'required|in:Available,OnTrip,Inactive',
        ], [
            'name.required' => 'Nama pengemudi wajib diisi',
            'phone.required' => 'Nomor telepon wajib diisi',
            'sim_number.required' => 'Nomor SIM wajib diisi',
            'sim_type.required' => 'Jenis SIM wajib dipilih',
            'nik.required' => 'NIK wajib diisi',
            'nik.numeric' => 'NIK harus berupa angka',
            'nik.digits' => 'NIK harus 16 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'address.required' => 'Alamat wajib diisi',
            'status.required' => 'Status pengemudi wajib dipilih',
        ]);

        DB::beginTransaction();

        try {
            $driver->update($validate);

            // Sync name to user account
            if ($driver->user) {
                $driver->user->update(['name' => $validate['name']]);
            }

            DB::commit();
            return to_route('driver.index')->withSuccess('Data pengemudi berhasil diubah');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('driver.edit', $driver)->withError('Gagal mengubah pengemudi: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Driver $driver)
    {
        DB::beginTransaction();

        try {
            $user = $driver->user;
            $driver->delete();

            // Delete the linked user account as well
            if ($user) {
                $user->delete();
            }

            DB::commit();
            return to_route('driver.index')->withSuccess('Pengemudi dan akun user berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('driver.index')->withError('Gagal menghapus pengemudi: ' . $e->getMessage());
        }
    }
}
