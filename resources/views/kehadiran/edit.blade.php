@extends('layouts.app')

@section('title', 'Edit Kehadiran')

@section('contents')
<div class="container">
    <div class="card border-0 shadow-sm rounded">
        <div class="card-body">
            {{-- Notifikasi Error --}}
            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert"
                style="background-color: rgb(207, 204, 157); color: white; border-color: rgb(207, 204, 157);">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><strong>Oops!</strong> Terdapat kesalahan dalam pengisian form. Silakan periksa kembali isian Anda.</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <form action="{{ route('kehadiran.update', $kehadiran->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Tanggal Rekap --}}
                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal Rekap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-calendar-event-fill"></i></span>
                        <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ $kehadiran->tanggal }}" required>
                    </div>
                </div>

                {{-- Dua Kolom --}}
                <div class="row">
                    {{-- KIRI --}}
                    <div class="col-md-6">
                        {{-- NIK --}}
                        <div class="mb-3">
                            <label class="form-label">NIK</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-credit-card-2-front-fill"></i></span>
                                <input type="text" name="nik" class="form-control" value="{{ $kehadiran->nik }}" readonly>
                            </div>
                        </div>

                        {{-- Nama Karyawan --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Karyawan</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                <input type="text" name="nama_karyawan" class="form-control" value="{{ $kehadiran->nama_karyawan }}" readonly>
                            </div>
                        </div>

                        {{-- Jabatan --}}
                        <div class="mb-3">
                            <label class="form-label">Jabatan</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-briefcase-fill"></i></span>
                                <input type="text" name="nama_jabatan" class="form-control" value="{{ $kehadiran->nama_jabatan }}" readonly>
                            </div>
                        </div>

                        {{-- Masuk --}}
                        <div class="mb-3">
                            <label class="form-label">Masuk</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-check-circle-fill"></i></span>
                                <input type="number" name="jumlah_masuk" class="form-control" value="{{ $kehadiran->jumlah_masuk }}" min="0" required>
                            </div>
                        </div>

                        {{-- Hidden --}}
                        <input type="hidden" name="karyawan_id" value="{{ $kehadiran->karyawan_id }}">
                    </div>

                    {{-- KANAN --}}
                    <div class="col-md-6">
                        {{-- Alpha --}}
                        <div class="mb-3">
                            <label class="form-label">Alpha</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-x-circle-fill"></i></span>
                                <input type="number" name="jumlah_alpha" class="form-control" value="{{ $kehadiran->jumlah_alpha }}" min="0" required>
                            </div>
                        </div>

                        {{-- Sakit --}}
                        <div class="mb-3">
                            <label class="form-label">Sakit</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-thermometer-half"></i></span>
                                <input type="number" name="jumlah_sakit" class="form-control" value="{{ $kehadiran->jumlah_sakit }}" min="0" required>
                            </div>
                        </div>

                        {{-- Izin --}}
                        <div class="mb-3">
                            <label class="form-label">Izin</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-journal-check"></i></span>
                                <input type="number" name="jumlah_izin" class="form-control" value="{{ $kehadiran->jumlah_izin }}" min="0" required>
                            </div>
                        </div>

                        {{-- Cuti --}}
                        <div class="mb-4">
                            <label class="form-label">Cuti</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-check-fill"></i></span>
                                <input type="number" name="jumlah_cuti" class="form-control" value="{{ $kehadiran->jumlah_cuti }}" min="0" required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-center gap-2">
                    <button type="submit" class="btn btn-success"
                        style="background-color: rgb(80, 78, 51); border-color: rgb(80, 78, 51);">
                        <i class="bi bi-arrow-repeat me-1"></i> Update
                    </button>
                    <a href="{{ route('kehadiran.index') }}" class="btn btn-secondary"
                        style="background-color: rgb(158, 154, 100); border-color: rgb(158, 154, 100);">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
