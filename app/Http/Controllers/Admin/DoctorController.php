<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'polyclinic_id' => ['required', 'integer', 'exists:polyclinics,id'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'dokter',
                'is_active' => true,
            ]);

            Doctor::create([
                'user_id' => $user->id,
                'polyclinic_id' => $data['polyclinic_id'],
            ]);
        });

        return back()->with('success', 'Akun dan data dokter berhasil ditambahkan.');
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($doctor->user_id)],
            'polyclinic_id' => ['required', 'integer', 'exists:polyclinics,id'],
        ]);

        DB::transaction(function () use ($doctor, $data) {
            $doctor->user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $doctor->update([
                'polyclinic_id' => $data['polyclinic_id'],
            ]);
        });

        return back()->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function toggleActive(Doctor $doctor): RedirectResponse
    {
        $doctor->user->update([
            'is_active' => ! $doctor->user->is_active,
        ]);

        $status = $doctor->user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun dokter berhasil {$status}.");
    }
}
