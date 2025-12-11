<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EvaluasiController extends Controller
{
    /**
     * Display the evaluasi guru page.
     */
    public function index()
    {
        return view('guru.evaluasi');
    }
    
    /**
     * Display rubrik penilaian page.
     */
    public function rubrik()
    {
        return view('guru.evaluasi.rubrik');
    }
    
    /**
     * Display lembar penilaian page.
     */
    public function lembarPenilaian()
    {
        return view('guru.evaluasi.lembar-penilaian');
    }
}

