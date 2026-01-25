<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Peminjaman extends Model
{
    use Notifiable;
    
    protected $table = 'peminjaman';
    
    protected $fillable = [
        'mahasiswa_id',
        'barang_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali_estimasi',
        'tanggal_kembali_aktual',
        'status',
        'alasan_penolakan',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali_estimasi' => 'date',
        'tanggal_kembali_aktual' => 'date',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
