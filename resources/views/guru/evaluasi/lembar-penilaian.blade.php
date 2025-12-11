@extends('layouts.guru')

@section('title', 'Lembar Penilaian')

@section('content')
<div class="content-header">
    <h1 class="content-title">Lembar Penilaian (LP)</h1>
    <p class="content-subtitle">Isi dan kelola lembar penilaian untuk setiap siswa</p>
</div>

<div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; color: #1f2937;">Daftar Lembar Penilaian</h2>
        <button style="background: #4CAF50; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
            + Buat Lembar Penilaian
        </button>
    </div>
    
    <div style="text-align: center; padding: 3rem; color: #6b7280;">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-bottom: 1rem; opacity: 0.5;">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
        </svg>
        <p>Belum ada lembar penilaian. Klik "Buat Lembar Penilaian" untuk membuat lembar penilaian baru.</p>
    </div>
</div>
@endsection

