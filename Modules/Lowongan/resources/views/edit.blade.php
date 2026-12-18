@extends('layouts.main')
@section('title', 'Edit Lowongan - JobFinder Bandung')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Edit Lowongan Pekerjaan</div>
            <div class="card-body">
                <form action="{{ route('lowongan.update', $lowongan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Posisi Pekerjaan <span class="text-danger">*</span></label>
                        <input type="text" name="posisi" value="{{ old('posisi', $lowongan->posisi) }}" class="form-control @error('posisi') is-invalid @enderror">
                        @error('posisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="perusahaan" value="{{ old('perusahaan', $lowongan->perusahaan) }}" class="form-control @error('perusahaan') is-invalid @enderror">
                        @error('perusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi Kerja <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi_kerja" value="{{ old('lokasi_kerja', $lowongan->lokasi_kerja) }}" class="form-control @error('lokasi_kerja') is-invalid @enderror">
                        @error('lokasi_kerja') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gaji (Opsional, angka saja)</label>
                        <input type="number" name="gaji" value="{{ old('gaji', $lowongan->gaji) }}" class="form-control @error('gaji') is-invalid @enderror">
                        @error('gaji') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Pekerjaan</label>
                        <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui Lowongan</button>
                        <a href="{{ route('lowongan.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection