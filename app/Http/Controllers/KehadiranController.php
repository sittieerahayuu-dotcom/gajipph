<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\PerhitunganPphController;
use App\Http\Controllers\PerhitunganGajiController;
use Carbon\Carbon;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        // Tangkap jumlah data per halaman, default 10, bisa diubah lewat query param 'entries'
        $perPage = $request->input('entries', 5);
        if (!in_array($perPage, [5, 10, 25, 50, 100])) {
            $perPage = 5; // fallback jika input tidak valid
        }

        // Mulai query dengan relasi karyawan dan jabatan, urutkan berdasarkan id
        $query = Kehadiran::with(['karyawan.jabatan'])->orderBy('id', 'asc');

        // Filter pencarian nama karyawan, NIK, atau nama jabatan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('karyawan', function ($q) use ($search) {
                $q->where('nama_karyawan', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhereHas('jabatan', function ($q2) use ($search) {
                        $q2->where('nama_jabatan', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan bulan kehadiran (bulan tanggal)
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // Filter berdasarkan tahun kehadiran (tahun tanggal)
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        // Jalankan paginasi dengan parameter perPage dan bawa query string agar filter & search tetap di URL
        $kehadirans = $query->paginate($perPage)->withQueryString();

        // Buat pesan filter yang informatif untuk ditampilkan di view
        $bulanText = $request->filled('bulan')
            ? \Carbon\Carbon::create()->month($request->bulan)->translatedFormat('F')
            : 'Semua Bulan';

        $tahunText = $request->filled('tahun')
            ? $request->tahun
            : 'Semua Tahun';

        $filterMessage = "Menampilkan data kehadiran bulan <strong>{$bulanText}</strong> tahun <strong>{$tahunText}</strong>";

        // Return view dengan data yang dibutuhkan
        return view('kehadiran.index', compact('kehadirans', 'filterMessage'));
    }

    public function create()
    {
        $karyawans = Karyawan::all();
        return view('kehadiran.create', compact('karyawans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'data.*.nik' => 'required|string',
            'data.*.karyawan_id' => 'required|exists:karyawans,id',
            'data.*.jumlah_masuk' => 'required|integer|min:0',
            'data.*.jumlah_alpha' => 'required|integer|min:0',
            'data.*.jumlah_sakit' => 'required|integer|min:0',
            'data.*.jumlah_izin' => 'required|integer|min:0',
            'data.*.jumlah_cuti' => 'required|integer|min:0',
        ]);

        $tanggalInput = Carbon::parse($request->tanggal);
        $bulan = $tanggalInput->format('m');
        $tahun = $tanggalInput->format('Y');

        $errors = [];
        $successCount = 0;

        foreach ($request->data as $data) {
            // Cek data kehadiran untuk karyawan di bulan & tahun sama
            $exists = Kehadiran::where('karyawan_id', $data['karyawan_id'])
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->exists();

            if ($exists) {
                // Jika sudah ada, simpan error per karyawan supaya user tahu
                $errors[] = "Data kehadiran untuk karyawan ID {$data['karyawan_id']} di bulan {$bulan}/{$tahun} sudah ada.";
                continue; // skip insert data ini
            }

            // Jika belum ada, buat data baru
            Kehadiran::create([
                'tanggal' => $tanggalInput->startOfMonth(), // supaya tanggal konsisten di awal bulan
                'karyawan_id' => $data['karyawan_id'],
                'nik' => $data['nik'],
                'nama_karyawan' => $data['nama_karyawan'],
                'nama_jabatan' => $data['nama_jabatan'],
                'jumlah_masuk' => $data['jumlah_masuk'],
                'jumlah_alpha' => $data['jumlah_alpha'],
                'jumlah_sakit' => $data['jumlah_sakit'],
                'jumlah_izin' => $data['jumlah_izin'],
                'jumlah_cuti' => $data['jumlah_cuti'],
            ]);

            $karyawan = Karyawan::find($data['karyawan_id']);

            // Hitung PPh21 dan Gaji
            $pphController = new PerhitunganPphController();
            $pphController->hitungPph21($karyawan, $tanggalInput);

            $gajiController = new PerhitunganGajiController();
            $gajiController->hitungGaji($karyawan, $tanggalInput);

            $successCount++;
        }

        // Buat pesan sukses dan error
        $message = "$successCount data kehadiran bisa di tambahkan";
        if (count($errors) > 0) {
            $message .= " Karena: <br>" . implode('<br>', $errors);
            return redirect()->route('kehadiran.index')->with('error', $message);
        }

        return redirect()->route('kehadiran.index')->with('success', $message);
    }


    public function edit($id)
    {
        $kehadiran = Kehadiran::findOrFail($id);
        $karyawans = Karyawan::all();
        return view('kehadiran.edit', compact('kehadiran', 'karyawans'));
    }

    public function update(Request $request, $id)
    {
        $kehadiran = Kehadiran::findOrFail($id);

        $request->validate([
            'tanggal' => 'required|date',
            'nik' => 'required|string',
            'karyawan_id' => 'required|exists:karyawans,id',
            'jumlah_masuk' => 'required|integer|min:0',
            'jumlah_alpha' => 'required|integer|min:0',
            'jumlah_sakit' => 'required|integer|min:0',
            'jumlah_izin' => 'required|integer|min:0',
            'jumlah_cuti' => 'required|integer|min:0',
        ]);

        $kehadiran->update([
            'tanggal' => $request->tanggal,
            'nik' => $request->nik,
            'karyawan_id' => $request->karyawan_id,
            'nama_karyawan' => $request->nama_karyawan,
            'nama_jabatan' => $request->nama_jabatan,
            'jumlah_masuk' => $request->jumlah_masuk,
            'jumlah_alpha' => $request->jumlah_alpha,
            'jumlah_sakit' => $request->jumlah_sakit,
            'jumlah_izin' => $request->jumlah_izin,
            'jumlah_cuti' => $request->jumlah_cuti,
        ]);

        $tanggal = Carbon::parse($request->tanggal)->startOfMonth();
        $karyawan = Karyawan::find($request->karyawan_id);

        $pphController = new PerhitunganPphController();
        $pphController->hitungPph21($karyawan, $tanggal);

        $gajiController = new PerhitunganGajiController();
        $gajiController->hitungGaji($karyawan, $tanggal);

        return redirect()->route('kehadiran.index')->with('success', 'Rekap Kehadiran berhasil diperbarui dan PPh serta Gaji dihitung ulang!');
    }

    public function destroy($id)
    {
        $kehadiran = Kehadiran::findOrFail($id);
        $kehadiran->delete();
        return redirect()->route('kehadiran.index')->with('success', 'Kehadiran berhasil dihapus');
    }

    public function hapusBulanan(Request $request)
    {
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        if (!$bulan || !$tahun) {
            return back()->with('error', 'Bulan dan tahun wajib dipilih.');
        }

        $deleted = Kehadiran::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->delete();

        return back()->with('success', "$deleted data berhasil dihapus untuk bulan $bulan tahun $tahun.");
    }

    public function laporan(Request $request)
    {

        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $karyawanId = $request->karyawan_id;

        $karyawans = Karyawan::all();

        $kehadirans = Kehadiran::when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
            ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
            ->when($karyawanId, fn($q) => $q->where('karyawan_id', $karyawanId))
            ->get();

        return view('kehadiran.laporan-kehadiran', compact('kehadirans', 'bulan', 'tahun', 'karyawanId', 'karyawans'));
    }

    public function cetakLaporan(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2020',
            'bulan' => 'nullable|integer|min:1|max:12',
        ], [
            'tahun.required' => 'Tahun harus dipilih.',
            'bulan.integer' => 'Format bulan tidak valid.',
        ]);

        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $karyawanId = $request->karyawan_id;

        $query = Kehadiran::query()
            ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
            ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan));

        if ($karyawanId) {
            $query->where('karyawan_id', $karyawanId);
        }

        $kehadirans = $query->get();
        $karyawans = Karyawan::all();

        if ($request->has('preview')) {
            return view('kehadiran.cetak-kehadiran', compact('kehadirans', 'bulan', 'tahun', 'karyawanId', 'karyawans'));
        }

        $fileNameBulan = $bulan ?? 'semua-bulan';
        $fileNameTahun = $tahun ?? 'semua-tahun';

        $pdf = PDF::loadView('kehadiran.cetak-kehadiran', compact('kehadirans', 'bulan', 'tahun', 'karyawanId', 'karyawans'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream("Laporan-Kehadiran-{$fileNameBulan}-{$fileNameTahun}.pdf");
    }
}
