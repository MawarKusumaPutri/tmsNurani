<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'nama',
        'kode',
    ];

    /**
     * Get the users (guru) that teach this subject.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'guru_mata_pelajaran');
    }
}

