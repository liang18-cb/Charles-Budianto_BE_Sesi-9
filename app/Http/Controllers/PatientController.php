<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    /**
     * Menampilkan daftar semua pasien.
     */
    public function index()
    {
        $patients = Patient::latest()->get(); // Mengambil data terbaru di urutan teratas
        return view('patients.index', compact('patients'));
    }

    /**
     * Menampilkan form untuk tambah pasien baru.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Menyimpan data pasien baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email',
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only(['name', 'email']);

        // 2. Logika Upload Foto
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('patients', 'public');
            $data['photo'] = 'storage/' . $path;
        }

        // 3. Simpan ke Database
        Patient::create($data);

        return redirect()->route('patients.index')
            ->with('success', 'Pasien ' . $request->name . ' berhasil didaftarkan!');
    }

    /**
     * Menampilkan form edit pasien.
     */
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    /**
     * Memperbarui data pasien.
     */
    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        // Validasi (email unik kecuali untuk diri sendiri)
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email,' . $id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only(['name', 'email']);

        // Logika Ganti Foto
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($patient->photo) {
                $oldPath = str_replace('storage/', '', $patient->photo);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('photo')->store('patients', 'public');
            $data['photo'] = 'storage/' . $path;
        }

        $patient->update($data);

        return redirect()->route('patients.index')
            ->with('success', 'Data pasien berhasil diperbarui!');
    }

    /**
     * Menghapus pasien dan fotonya.
     */
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);

        // Hapus file foto dari folder storage sebelum hapus data
        if ($patient->photo) {
            $oldPath = str_replace('storage/', '', $patient->photo);
            Storage::disk('public')->delete($oldPath);
        }

        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Pasien berhasil dihapus dari sistem.');
    }
}