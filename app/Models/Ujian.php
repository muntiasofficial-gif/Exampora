<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ujian extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_ujian',
        'mata_pelajaran_id',
        'kelas_id',
        'guru_id',
        'deskripsi',
        'waktu_mulai',
        'durasi',
        'status',
    ];

    public function mataPelajaran() {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function kelas () {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function guru () {
        return $this->belongsTo(User::class, 'guru_id');
    }
}
