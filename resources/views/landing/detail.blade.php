@extends('layouts.app')
@section('title', $kuis->judul)

@section('content')
    <section class="py-5">
        <div class="container">
            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="/kuis">Kuis</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($kuis->judul, 30) }}</li>
                </ol>
            </nav>

            <div class="row">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-primary fs-6">{{ $kuis->kategori->nama }}</span>
                                @if($kuis->isAktif())
                                    <span class="badge bg-success fs-6">
                                        <i class="bi bi-check-circle"></i> Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-danger fs-6">
                                        <i class="bi bi-x-circle"></i> Tidak Tersedia
                                    </span>
                                @endif
                            </div>

                            <h2 class="mb-3">{{ $kuis->judul }}</h2>
                            
                            <p class="text-muted">{{ $kuis->deskripsi }}</p>

                            <hr>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong><i class="bi bi-person"></i> Pengajar:</strong><br>
                                    {{ $kuis->guru->name }}
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong><i class="bi bi-clock"></i> Durasi:</strong><br>
                                    {{ $kuis->durasi }} menit
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong><i class="bi bi-question-circle"></i> Jumlah Soal:</strong><br>
                                    {{ $kuis->jumlah_soal }} soal
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong><i class="bi bi-trophy"></i> Passing Grade:</strong><br>
                                    {{ $kuis->passing_grade }}%
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong><i class="bi bi-calendar"></i> Tanggal Mulai:</strong><br>
                                    {{ $kuis->tanggal_mulai->format('d M Y, H:i') }}
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong><i class="bi bi-calendar-check"></i> Tanggal Selesai:</strong><br>
                                    {{ $kuis->tanggal_selesai->format('d M Y, H:i') }}
                                </div>
                            </div>

                            <hr>

                            <h5>📋 Instruksi:</h5>
                            <ul class="text-muted">
                                <li>Kuis terdiri dari {{ $kuis->jumlah_soal }} soal pilihan ganda</li>
                                <li>Waktu pengerjaan {{ $kuis->durasi }} menit</li>
                                <li>Nilai minimal untuk lulus: {{ $kuis->passing_grade }}%</li>
                                @if($kuis->acak_soal)
                                    <li>Soal akan diacak urutannya</li>
                                @endif
                                @if($kuis->acak_jawaban)
                                    <li>Jawaban akan diacak</li>
                                @endif
                            </ul>

                            @guest
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> 
                                    Silakan <a href="/login">login</a> untuk mengerjakan kuis ini.
                                </div>
                            @else
                                @if(Auth::user()->role === 'siswa')
                                    @if($kuis->isAktif())
                                        <div class="alert alert-success">
                                            <i class="bi bi-info-circle"></i> 
                                            Kuis ini tersedia untuk dikerjakan!
                                        </div>
                                        <a href="#" class="btn btn-primary btn-lg">
                                            <i class="bi bi-play-circle"></i> Mulai Mengerjakan
                                        </a>
                                    @else
                                        <div class="alert alert-danger">
                                            <i class="bi bi-x-circle"></i> 
                                            Kuis ini tidak tersedia saat ini.
                                        </div>
                                    @endif
                                @else
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> 
                                        Anda login sebagai {{ ucfirst(Auth::user()->role) }}.
                                    </div>
                                @endif
                            @endguest
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h5 class="card-title">📊 Statistik Kuis</h5>
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Peserta:</span>
                                <strong>{{ $kuis->hasilKuis->count() }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Rata-rata Nilai:</span>
                                <strong>
                                    @php
                                        $avg = $kuis->hasilKuis()->whereNotNull('nilai')->avg('nilai');
                                    @endphp
                                    {{ $avg ? round($avg, 1) : '-' }}
                                </strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Nilai Tertinggi:</span>
                                <strong>
                                    @php
                                        $max = $kuis->hasilKuis()->max('nilai');
                                    @endphp
                                    {{ $max ?: '-' }}
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection