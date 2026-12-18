@extends('layouts.main')
@section('title', 'Daftar Lowongan - JobFinder Bandung')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h3 class="fw-bold mb-0">Daftar Lowongan Kerja</h3>
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('lowongan.create') }}" class="btn btn-primary">+ Tambah Lowongan</a>
    @endif
</div>

{{-- Form Pencarian --}}
<form action="{{ route('lowongan.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari posisi, perusahaan, atau lokasi...">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        @if(!empty($search))
            <a href="{{ route('lowongan.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Posisi</th>
                    <th>Perusahaan</th>
                    <th>Lokasi Kerja</th>
                    <th>Gaji</th>
                    <th>Deskripsi</th>
                    @if(Auth::user()->role === 'admin')
                        <th width="160">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($lowongans as $index => $item)
                <tr>
                    <td>{{ $lowongans->firstItem() + $index }}</td>
                    <td class="fw-semibold">{{ $item->posisi }}</td>
                    <td>{{ $item->perusahaan }}</td>
                    <td>{{ $item->lokasi_kerja }}</td>
                    <td>{{ $item->gaji ? 'Rp ' . number_format($item->gaji, 0, ',', '.') : 'Kompetitif' }}</td>
                    <td>{{ Str::limit($item->deskripsi, 60) ?? '-' }}</td>
                    @if(Auth::user()->role === 'admin')
                    <td>
                        <a href="{{ route('lowongan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('lowongan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ Auth::user()->role === 'admin' ? 7 : 6 }}" class="text-center text-muted py-4">
                        Belum ada data lowongan pekerjaan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $lowongans->links('pagination::bootstrap-5') }}
</div>
@endsection