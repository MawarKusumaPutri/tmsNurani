@extends('layouts.guru')

@section('title', 'Kuis')

@section('content')
<div class="content-header">
    <h1 class="content-title">Kuis</h1>
    <p class="content-subtitle">Buat dan kelola kuis untuk siswa</p>
</div>

<div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; color: #1f2937;">Daftar Kuis</h2>
        <button style="background: #4CAF50; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
            + Buat Kuis Baru
        </button>
    </div>
    
    <div style="text-align: center; padding: 3rem; color: #6b7280;">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-bottom: 1rem; opacity: 0.5;">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <p>Belum ada kuis. Klik "Buat Kuis Baru" untuk membuat kuis pertama Anda.</p>
    </div>
</div>
@endsection

