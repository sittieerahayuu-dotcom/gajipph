<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    // Tampilkan semua karyawan
   public function index(Request $request)
{
    // Ambil jumlah per halaman dari parameter 'entries', default 5
    $perPage = $request->input('entries', 5);

    // Validasi entries agar hanya nilai tertentu yang diperbolehkan
    if (!in_array($perPage, [5, 10, 25, 50, 100])) {
        $perPage = 5;
    }

    // Ambil kata kunci pencarian jika ada
    $search = $request->input('search');

    // Query karyawan dengan pencarian
    $query = Karyawan::with('jabatan')->when($search, function ($q) use ($search) {
        $q->where('nik', 'like', '%' . $search . '%')
         ->orWhere('no_induk', 'like', '%' . $search . '%')
            ->orWhere('nama_karyawan', 'like', '%' . $search . '%')
            ->orWhere('jenis_kelamin', 'like', '%' . $search . '%')
            ->orWhere('status', 'like', '%' . $search . '%')
            ->orWhere('kode_ptkp', 'like', '%' . $search . '%')
            ->orWhere('status_karyawan', 'like', '%' . $search . '%');
    });

    // Pagination
    $karyawans = $query->orderBy('id', 'asc')->paginate($perPage);

    return view('karyawan.index', compact('karyawans'));
}


    // Tampilkan form tambah karyawan
    public function create()
    {
        $jabatans = Jabatan::all();
        return view('karyawan.create', compact('jabatans'));
    }

    // Simpan data karyawan baru
    public function store(Request $request)
{
    $validated = $request->validate([
        'nik' => 'required|numeric|unique:karyawans,nik',
        'nama_karyawan' => 'required|string|max:40',
        'jabatan_id' => 'required|exists:jabatans,id',
        'jenis_kelamin' => 'required|in:Laki-Laki,Perempuan',
        'status' => 'required|in:Menikah,Belum Menikah',
        'jumlah_tanggungan_anak' => 'required|integer|min:0|max:3',
        'status_karyawan' => 'required|in:Aktif,Nonaktif',
    ]);

    // ✅ Tambahkan kode PTKP otomatis
    $validated['kode_ptkp'] = $this->generateKodePtkp($validated['status'], $validated['jumlah_tanggungan_anak']);

    // ✅ Tambahkan No Induk otomatis
    $validated['no_induk'] = Karyawan::generateNoInduk();

    // Simpan data
    Karyawan::create($validated);

    return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan.');
}


    // Tampilkan form edit
    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $jabatans = Jabatan::all();

        return view('karyawan.edit', compact('karyawan', 'jabatans'));
    }

    // Simpan update
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nik' => 'required|numeric|unique:karyawans,nik,' . $id,
            'nama_karyawan' => 'required|string|max:255',
            'jabatan_id' => 'required|exists:jabatans,id',
            'jenis_kelamin' => 'required|in:Laki-Laki,Perempuan',
            'status' => 'required|in:Menikah,Belum Menikah',
            'jumlah_tanggungan_anak' => 'required|integer|min:0|max:3',
            'status_karyawan' => 'required|in:Aktif,Nonaktif',
        ]);

        $validated['kode_ptkp'] = $this->generateKodePtkp($validated['status'], $validated['jumlah_tanggungan_anak']);

        $karyawan = Karyawan::findOrFail($id);
        $karyawan->update($validated);

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    // Hapus karyawan
   public function destroy($id)
{
    $karyawan = Karyawan::findOrFail($id);

    // Cek apakah masih ada kehadiran, kalau ada, bisa abaikan atau log
    // Kehadiran::where('karyawan_id', $id)->exists() => kalau kamu butuh peringatan

    $karyawan->delete(); // Hanya hapus data karyawan, relasi lain tidak ikut terhapus

    return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus.');
}


    // Fungsi bantu untuk kode PTKP
    private function generateKodePtkp($status, $tanggungan)
    {
        if ($status === 'Menikah') {
            return 'K/' . min($tanggungan, 3); // maksimal 3
        } else {
            return 'T/0';
        }
    }
}
