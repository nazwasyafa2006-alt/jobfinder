<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Modules\Lamaran\Models\Lamaran;
use Modules\Lowongan\Models\Lowongan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalLowongan = Lowongan::count();
        $totalLamaran = Lamaran::count();
        $lamaranSaya = Lamaran::with('lowongan')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard', compact('user', 'totalLowongan', 'totalLamaran', 'lamaranSaya'));
    }

    public function profile()
    {
        return view('profile', ['user' => Auth::user()]);
    }
}