@extends('layouts.main')
@section('title', 'Dashboard - JobFinder Bandung')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold">Dashboard {{ ucfirst($user->role) }}</h3>
    <p class="text-muted">Halo, <strong>{{ $user->name }}</strong>! Selamat datang di Portal Lowongan Kerja Kabupaten Bandung.</p>
</div>

@if($user->role === 'admin')
    {{-- TAMPILAN KHUSUS ADMIN --}}
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-primary shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Total Lowongan Kerja</h6>
                    <h2 class="fw-bold text-primary">{{ $totalLowongan }}</h2>
                    <a href="{{ route('lowongan.index') }}" class="btn btn-sm btn-outline-primary mt-2">Kelola Lowongan →</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-success shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Total Lamaran Masuk</h6>
                    <h2 class="fw-bold text-success">{{ $totalLamaran }}</h2>
                    <a href="{{ route('lamaran.index') }}" class="btn btn-sm btn-outline-success mt-2">Lihat Semua Lamaran →</a>
                </div>
            </div>
        </div>
    </div>
@else
    {{-- TAMPILAN KHUSUS PELAMAR --}}
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold">Riwayat Lamaran Saya ({{ $lamaranSaya->count() }})</span>
            <a href="{{ route('lamaran.index') }}" class="btn btn-sm btn-primary">+ Ajukan / Kelola Lamaran</a>
        </div>
        <div class="card-body">
            @if($lamaranSaya->isEmpty())
                <p class="text-muted mb-0">Anda belum mengirim lamaran pekerjaan. Silakan cek menu <a href="{{ route('lowongan.index') }}">Lowongan</a> atau <a href="{{ route('lamaran.index') }}">Lamaran</a>.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Posisi</th>
                                <th>Perusahaan</th>
                                <th>Deskripsi Singkat</th>
                                <th>CV</th>
                                <th>Tanggal Lamar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lamaranSaya as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->lowongan->posisi ?? '-' }}</td>
                                <td>{{ $item->lowongan->perusahaan ?? '-' }}</td>
                                <td>{{ $item->deskripsi_lamaran }}</td>
                                <td>
                                    @if($item->cv_file)
                                        <a href="{{ asset('storage/' . $item->cv_file) }}" target="_blank" class="btn btn-sm btn-outline-info">Lihat CV</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endif
@endsection