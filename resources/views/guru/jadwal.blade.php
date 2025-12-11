@extends('layouts.guru')

@section('title', 'Jadwal Mengajar')

@section('content')
<div class="content-header">
    <h1 class="content-title">Jadwal Mengajar</h1>
    <p class="content-subtitle">Lihat dan kelola jadwal mengajar Anda</p>
</div>

<div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div style="margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; color: #1f2937; margin-bottom: 1rem;">Jadwal Minggu Ini</h2>
        
        <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 1rem; margin-bottom: 2rem;">
            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
            <div style="background: #F0F4F0; padding: 1rem; border-radius: 8px; text-align: center;">
                <div style="font-weight: 600; color: #2E7D32; margin-bottom: 0.5rem;">{{ $day }}</div>
                <div style="font-size: 0.9rem; color: #6b7280;">-</div>
            </div>
            @endforeach
        </div>
    </div>
    
    <div style="text-align: center; padding: 2rem; color: #6b7280;">
        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-bottom: 1rem; opacity: 0.5;">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        <p>Jadwal mengajar akan ditampilkan di sini</p>
    </div>
</div>
@endsection

