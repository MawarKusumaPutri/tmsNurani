<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with photos.
     */
    public function index()
    {
        $photoPath = public_path('image/foto_MTS');
        $photos = [];
        
        if (File::exists($photoPath)) {
            $files = File::files($photoPath);
            $sortedPhotos = [];
            $firstPhoto = null;
            $otherPhotos = [];
            
            // Separate the second photo (111603) to be shown first
            foreach ($files as $file) {
                $filename = $file->getFilename();
                if (strpos($filename, '111603') !== false) {
                    // This is the second photo, put it first
                    $firstPhoto = $file;
                } else {
                    $otherPhotos[] = $file;
                }
            }
            
            // Build photos array: second photo first, then others
            if ($firstPhoto) {
                $sortedPhotos[] = $firstPhoto;
            }
            foreach ($otherPhotos as $file) {
                $sortedPhotos[] = $file;
            }
            
            // If no specific photo found, use original order
            if (empty($sortedPhotos)) {
                $sortedPhotos = $files;
            }
            
            foreach ($sortedPhotos as $file) {
                $photos[] = [
                    'name' => $file->getFilename(),
                    'url' => asset('image/foto_MTS/' . $file->getFilename()),
                    'path' => $file->getPathname()
                ];
            }
        }
        
        return view('dashboard', compact('photos'));
    }
}

