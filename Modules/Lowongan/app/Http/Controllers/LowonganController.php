<?php

namespace Modules\Lowongan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Lowongan\Http\Requests\LowonganRequest;
use Modules\Lowongan\Models\Lowongan;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $lowongans = Lowongan::when($search, function ($query, $search) {
                $query->where('posisi', 'like', "%{$search}%")
                      ->orWhere('perusahaan', 'like', "%{$search}%")
                      ->orWhere('lokasi_kerja', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('lowongan::index', compact('lowongans', 'search'));
    }

    public function create()
    {
        return view('lowongan::create');
    }

    public function store(LowonganRequest $request)
    {
        Lowongan::create($request->validated());

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan pekerjaan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        return view('lowongan::edit', compact('lowongan'));
    }

    public function update(LowonganRequest $request, $id)
    {
        $lowongan = Lowongan::findOrFail($id);
        $lowongan->update($request->validated());

        return redirect()->route('lowongan.index')
            ->with('success', 'Data lowongan pekerjaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        $lowongan->delete();

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan pekerjaan berhasil dihapus.');
    }
}