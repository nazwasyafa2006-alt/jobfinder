<?php

namespace Modules\Lamaran\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Lamaran\Http\Requests\LamaranRequest;
use Modules\Lamaran\Models\Lamaran;
use Modules\Lowongan\Models\Lowongan;

class LamaranController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::orderBy('posisi')->get();
        return view('lamaran::index', compact('lowongans'));
    }

    public function data()
    {
        $user = Auth::user();

        $query = Lamaran::with(['user', 'lowongan'])->latest();

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        $lamarans = $query->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'user_id' => $item->user_id,
                'nama_pelamar' => $item->user->name ?? '-',
                'lowongan_id' => $item->lowongan_id,
                'posisi' => $item->lowongan->posisi ?? '-',
                'perusahaan' => $item->lowongan->perusahaan ?? '-',
                'deskripsi_lamaran' => $item->deskripsi_lamaran,
                'nama_cv' => $item->nama_cv,
                'cv_url' => $item->cv_file ? asset('storage/' . $item->cv_file) : null,
                'created_at' => $item->created_at->format('d M Y H:i'),
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $lamarans,
        ]);
    }

    public function store(LamaranRequest $request)
    {
        if (Auth::user()->role === 'admin') {
            return response()->json(['status' => false, 'message' => 'Admin tidak dapat mengirim lamaran.'], 403);
        }

        $data = $request->validated();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('cv_file')) {
            $file = $request->file('cv_file');
            $data['nama_cv'] = $file->getClientOriginalName();
            $data['cv_file'] = $file->store('cv_lamaran', 'public');
        }

        $lamaran = Lamaran::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Lamaran pekerjaan berhasil dikirim!',
            'data' => $lamaran,
        ]);
    }

    public function show($id)
    {
        $lamaran = Lamaran::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $lamaran->user_id !== Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        return response()->json([
            'status' => true,
            'data' => $lamaran,
        ]);
    }

    public function update(LamaranRequest $request, $id)
    {
        $lamaran = Lamaran::findOrFail($id);

        if ($lamaran->user_id !== Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Anda tidak berhak mengubah lamaran ini.'], 403);
        }

        $data = $request->validated();

        if ($request->hasFile('cv_file')) {
            if ($lamaran->cv_file && Storage::disk('public')->exists($lamaran->cv_file)) {
                Storage::disk('public')->delete($lamaran->cv_file);
            }
            $file = $request->file('cv_file');
            $data['nama_cv'] = $file->getClientOriginalName();
            $data['cv_file'] = $file->store('cv_lamaran', 'public');
        }

        $lamaran->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Lamaran berhasil diperbarui!',
            'data' => $lamaran,
        ]);
    }

    public function destroy($id)
    {
        $lamaran = Lamaran::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $lamaran->user_id !== Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Anda tidak berhak menghapus lamaran ini.'], 403);
        }

        if ($lamaran->cv_file && Storage::disk('public')->exists($lamaran->cv_file)) {
            Storage::disk('public')->delete($lamaran->cv_file);
        }

        $lamaran->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data lamaran berhasil dihapus!',
        ]);
    }
}