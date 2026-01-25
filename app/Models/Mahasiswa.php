<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Mahasiswa extends Model
{
    use Notifiable;
    
    protected $table = 'mahasiswa';
    
    protected $fillable = [
        'npm',
        'nama',
        'email',
        'no_hp',
        'prodi',
        'angkatan',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
