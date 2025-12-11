@extends('layouts.guru')

@section('title', 'Presensi Siswa')

@section('content')
<div class="content-header">
    <h1 class="content-title">Presensi Siswa</h1>
    <p class="content-subtitle">Kelola kehadiran siswa di kelas Anda</p>
</div>

<div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; color: #1f2937;">Daftar Presensi</h2>
        <button style="background: #4CAF50; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
            + Catat Presensi
        </button>
    </div>
    
    <div style="text-align: center; padding: 3rem; color: #6b7280;">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-bottom: 1rem; opacity: 0.5;">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
        <p>Belum ada data presensi siswa. Klik "Catat Presensi" untuk mulai mencatat kehadiran.</p>
    </div>
</div>
@endsection

