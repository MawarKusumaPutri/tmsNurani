<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * Display the guru dashboard.
     */
    public function dashboard()
    {
        $user = auth()->user();
        $mataPelajaran = $user->mataPelajaran;
        
        return view('guru.dashboard', compact('mataPelajaran'));
    }
}

