@extends('layouts.app')

@section('title', 'Tambah Kehadiran')

@section('contents')
<div class="container">
    <form action="{{ route('kehadiran.store') }}" method="POST">
        @csrf

        <!-- Card Tanggal -->
        <div class="card mb-4 shadow-sm rounded">
            <div class="card-body">
                <h5 class="card-title mb-3">Tanggal Rekap</h5>
                <div class="mb-3">
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
            </div>
        </div>

        <!-- Card Tabel Kehadiran -->
        <div class="card shadow-sm rounded">
            <div class="card-body">
                <h5 class="card-title mb-3">Rekap Kehadiran Karyawan</h5>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>NIK</th>
                                <th>Nama Karyawan</th>
                                <th>Jabatan</th>
                                <th>Masuk</th>
                                <th>Alpha</th>
                                <th>Sakit</th>
                                <th>Izin</th>
                                <th>Cuti</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($karyawans as $karyawan)
                            <tr>
                                <td>
                                    {{ $karyawan->nik }}
                                    <input type="hidden" name="data[{{ $karyawan->id }}][nik]" value="{{ $karyawan->nik }}">
                                    <input type="hidden" name="data[{{ $karyawan->id }}][karyawan_id]" value="{{ $karyawan->id }}">
                                    <input type="hidden" name="data[{{ $karyawan->id }}][nama_karyawan]" value="{{ $karyawan->nama_karyawan }}">
                                    <input type="hidden" name="data[{{ $karyawan->id }}][nama_jabatan]" value="{{ $karyawan->jabatan->nama_jabatan }}">
                                </td>
                                <td>{{ $karyawan->nama_karyawan }}</td>
                                <td>{{ $karyawan->jabatan->nama_jabatan }}</td>
                                <td><input type="number" name="data[{{ $karyawan->id }}][jumlah_masuk]" class="form-control" min="0" value="0"></td>
                                <td><input type="number" name="data[{{ $karyawan->id }}][jumlah_alpha]" class="form-control" min="0" value="0"></td>
                                <td><input type="number" name="data[{{ $karyawan->id }}][jumlah_sakit]" class="form-control" min="0" value="0"></td>
                                <td><input type="number" name="data[{{ $karyawan->id }}][jumlah_izin]" class="form-control" min="0" value="0"></td>
                                <td><input type="number" name="data[{{ $karyawan->id }}][jumlah_cuti]" class="form-control" min="0" value="0"></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                 <div class="d-flex justify-content-center gap-2">
                      <button type="submit" class="btn btn-success" style="background-color: rgb(80, 78, 51); border-color: rgb(80, 78, 51);">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                    <a href="{{ route('kehadiran.index') }}" class="btn btn-secondary" style="background-color: rgb(158, 154, 100); border-color: rgb(158, 154, 100);">
                         <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
