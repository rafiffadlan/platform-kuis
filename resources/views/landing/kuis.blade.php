@extends('layouts.app')
@section('title', 'Daftar Kuis')

@section('content')
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="mb-4"><i class="bi bi-pc-display"></i> Daftar Kuis Tersedia</h2>

            {{-- Filter --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form action="/kuis" method="GET" class="row g-3">
                        <div class="col-md-8">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="🔍 Cari kuis..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Daftar Kuis --}}
            <div class="row g-4">
                @forelse($kuis as $k)
                    <div class="col-md-4">
                        <div class="card quiz-card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">{{ $k->kategori->nama }}</span>
                                    <span class="badge bg-success">Aktif</span>
                                </div>
                                
                                <h5 class="card-title">{{ Str::limit($k->judul, 50) }}</h5>
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-person"></i> {{ $k->guru->name }}
                                </p>
                                <p class="card-text text-muted small">
                                    {{ Str::limit($k->deskripsi, 100) }}
                                </p>
                                
                                <hr>
                                
                                <div class="row text-center small">
                                    <div class="col-4">
                                        <i class="bi bi-clock text-primary"></i><br>
                                        <strong>{{ $k->durasi }}</strong> menit
                                    </div>
                                    <div class="col-4">
                                        <i class="bi bi-question-circle text-success"></i><br>
                                        <strong>{{ $k->jumlah_soal }}</strong> soal
                                    </div>
                                    <div class="col-4">
                                        <i class="bi bi-trophy text-warning"></i><br>
                                        <strong>{{ $k->passing_grade }}</strong>%
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> 
                                        {{ $k->tanggal_mulai->format('d M Y') }} - {{ $k->tanggal_selesai->format('d M Y') }}
                                    </small>
                                </div>
                                
                                <a href="/kuis/{{ $k->id }}" class="btn btn-primary w-100 mt-3">
                                    <i class="bi bi-play-circle"></i> Mulai Kuis
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle"></i> Belum ada kuis tersedia.
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $kuis->withQueryString()->links() }}
            </div>
        </div>
    </section>
@endsection