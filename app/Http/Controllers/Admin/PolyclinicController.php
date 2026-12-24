<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Polyclinic;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PolyclinicController extends Controller
{
    public function index(): View
    {
        $polyclinics = Polyclinic::withCount('doctors')->orderBy('name')->get();
        $doctors = Doctor::with(['user', 'polyclinic'])->get();
        $schedules = Schedule::with(['doctor.user', 'doctor.polyclinic'])
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        return view('admin.kelola-data', compact('polyclinics', 'doctors', 'schedules'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:5', 'unique:polyclinics,code'],
        ]);

        Polyclinic::create([
            'name' => $data['name'],
            'code' => strtoupper($data['code']),
        ]);

        return back()->with('success', 'Poliklinik berhasil ditambahkan.');
    }

    public function update(Request $request, Polyclinic $polyclinic): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:5', Rule::unique('polyclinics', 'code')->ignore($polyclinic->id)],
        ]);

        $polyclinic->update([
            'name' => $data['name'],
            'code' => strtoupper($data['code']),
        ]);

        return back()->with('success', 'Data poliklinik berhasil diperbarui.');
    }

    public function destroy(Polyclinic $polyclinic): RedirectResponse
    {
        if ($polyclinic->doctors()->exists()) {
            return back()->with('error', 'Poliklinik tidak dapat dihapus karena masih memiliki dokter.');
        }

        $polyclinic->delete();

        return back()->with('success', 'Poliklinik berhasil dihapus.');
    }
}
