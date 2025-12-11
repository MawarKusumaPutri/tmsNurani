@extends('layouts.guru')

@section('title', 'Presensi Guru')

@section('content')
<div class="content-header">
    <h1 class="content-title">Presensi Guru</h1>
    <p class="content-subtitle">Catat kehadiran Anda setiap hari</p>
</div>

<div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; color: #1f2937;">Presensi Hari Ini</h2>
        <button style="background: #4CAF50; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
            Absen Masuk
        </button>
    </div>
    
    <div style="text-align: center; padding: 3rem; color: #6b7280;">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-bottom: 1rem; opacity: 0.5;">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
        </svg>
        <p>Catat kehadiran Anda dengan klik tombol "Absen Masuk"</p>
    </div>
</div>
@endsection

