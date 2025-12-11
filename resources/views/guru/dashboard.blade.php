@extends('layouts.guru')

@section('title', 'Dashboard Guru')

@section('content')
<div class="content-header">
    <h1 class="content-title">Dashboard Guru</h1>
    <p class="content-subtitle">Selamat datang di dashboard guru MTS NURUL AIMAN TANJUNGSARI</p>
    @if(isset($mataPelajaran) && $mataPelajaran->count() > 0)
        <div style="margin-top: 1rem; padding: 1rem; background: #f0f9ff; border-radius: 8px; border-left: 4px solid #3b82f6;">
            <strong style="color: #1e40af;">Tugas Mengajar:</strong>
            <span style="color: #1e3a8a;">{{ $mataPelajaran->pluck('nama')->join(', ') }}</span>
        </div>
    @endif
</div>

<div class="cards-grid">
    <div class="feature-card">
        <div class="card-icon blue">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="#3b82f6">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
            </svg>
        </div>
        <h3 class="card-title">RPP</h3>
        <p class="card-description">Kelola Rencana Pelaksanaan Pembelajaran Anda</p>
        <a href="{{ route('guru.rpp') }}" class="card-button blue">
            Buka
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </a>
    </div>
    
    <div class="feature-card">
        <div class="card-icon green">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="#4CAF50">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
        </div>
        <h3 class="card-title">Jadwal Mengajar</h3>
        <p class="card-description">Lihat dan kelola jadwal mengajar Anda</p>
        <a href="{{ route('guru.jadwal') }}" class="card-button green">
            Buka
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </a>
    </div>
    
    <div class="feature-card">
        <div class="card-icon yellow">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="#eab308">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
        </div>
        <h3 class="card-title">Evaluasi Guru</h3>
        <p class="card-description">Kelola rubrik penilaian dan evaluasi pembelajaran</p>
        <a href="{{ route('guru.evaluasi') }}" class="card-button yellow">
            Buka
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </a>
    </div>
</div>
@endsection

