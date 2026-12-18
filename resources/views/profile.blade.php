@extends('layouts.main')
@section('title', 'Profile - JobFinder Bandung')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Profil Pengguna</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="35%">Nama Lengkap</th>
                        <td>: {{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>: {{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Role / Peran</th>
                        <td>: <span class="badge bg-primary text-uppercase">{{ $user->role }}</span></td>
                    </tr>
                    <tr>
                        <th>Bergabung Sejak</th>
                        <td>: {{ $user->created_at->format('d F Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection