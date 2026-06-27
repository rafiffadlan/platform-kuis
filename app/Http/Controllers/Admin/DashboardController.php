<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kuis;
use App\Models\HasilKuis;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalKuis' => Kuis::count(),
            'kuisAktif' => Kuis::where('status', 'aktif')->count(),
            'totalSiswa' => User::where('role', 'siswa')->count(),
            'totalPeserta' => HasilKuis::count(),
            'kuisTerbaru' => Kuis::with(['guru', 'kategori'])
                ->latest()
                ->take(5)
                ->get(),
            'hasilTertinggi' => HasilKuis::with(['user', 'kuis'])
                ->whereNotNull('nilai')
                ->orderBy('nilai', 'desc')
                ->take(5)
                ->get(),
        ];

        return view('admin.dashboard', $data);
    }
}