@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>Total Kuis</small>
                            <h3 class="mb-0">{{ $totalKuis }}</h3>
                        </div>
                        <i class="bi bi-pc-display display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>Kuis Aktif</small>
                            <h3 class="mb-0">{{ $kuisAktif }}</h3>
                        </div>
                        <i class="bi bi-check-circle display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>Total Siswa</small>
                            <h3 class="mb-0">{{ $totalSiswa }}</h3>
                        </div>
                        <i class="bi bi-people display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>Total Peserta</small>
                            <h3 class="mb-0">{{ $totalPeserta }}</h3>
                        </div>
                        <i class="bi bi-clipboard-data display-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tables --}}
    <div class="row g-3">
        {{-- Kuis Terbaru --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Kuis Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kuisTerbaru as $k)
                                <tr>
                                    <td>{{ Str::limit($k->judul, 30) }}</td>
                                    <td><span class="badge bg-primary">{{ $k->kategori->nama }}</span></td>
                                    <td>
                                        @if($k->status === 'aktif')
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($k->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        Belum ada kuis
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Nilai Tertinggi --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-trophy"></i> Nilai Tertinggi</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($hasilTertinggi as $hasil)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $hasil->user->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ Str::limit($hasil->kuis->judul, 20) }}</small>
                                </div>
                                <span class="badge bg-warning text-dark rounded-pill">
                                    {{ $hasil->nilai }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-3">
                                Belum ada hasil kuis
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection