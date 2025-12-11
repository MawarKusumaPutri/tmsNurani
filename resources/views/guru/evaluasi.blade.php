@extends('layouts.guru')

@section('title', 'Evaluasi Guru')

@section('content')
<div class="content-header">
    <h1 class="content-title">Evaluasi Guru</h1>
    <p class="content-subtitle">Kelola rubrik penilaian, lembar penilaian, nilai formatif & sumatif, dan rekap hasil belajar</p>
</div>

<div class="cards-grid">
    <div class="feature-card">
        <div class="card-icon blue">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="#3b82f6">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <h3 class="card-title">Rubrik Penilaian</h3>
        <p class="card-description">Buat dan kelola rubrik penilaian untuk berbagai aspek pembelajaran</p>
        <a href="{{ route('guru.evaluasi.rubrik') }}" class="card-button blue">
            Buka
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </a>
    </div>
    
    <div class="feature-card">
        <div class="card-icon green">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="#4CAF50">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <line x1="10" y1="9" x2="8" y2="9"></line>
            </svg>
        </div>
        <h3 class="card-title">Lembar Penilaian (LP)</h3>
        <p class="card-description">Isi dan kelola lembar penilaian untuk setiap siswa</p>
        <a href="{{ route('guru.evaluasi.lembar-penilaian') }}" class="card-button green">
            Buka
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </a>
    </div>
    
    <div class="feature-card">
        <div class="card-icon yellow">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="#eab308">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
            </svg>
        </div>
        <h3 class="card-title">Nilai Formatif & Sumatif</h3>
        <p class="card-description">Kelola nilai formatif dan sumatif siswa</p>
        <a href="#" class="card-button yellow">
            Buka
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </a>
    </div>
    
    <div class="feature-card">
        <div class="card-icon purple">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="#a855f7">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
            </svg>
        </div>
        <h3 class="card-title">Rekap Hasil Belajar</h3>
        <p class="card-description">Lihat rekap hasil belajar dan laporan siswa</p>
        <a href="#" class="card-button purple" style="background: #a855f7;">
            Buka
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
        </a>
    </div>
</div>
@endsection

