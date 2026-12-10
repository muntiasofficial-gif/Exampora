<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Ujian;
use App\Models\User;
use App\Models\JawabanUjian;

class HasilUjian extends Model
{
    use HasFactory;
    protected $fillable = [
        'ujian_id',
        'murid_id',
        'nilai',
        'waktu_mulai',
        'waktu_selesai',
        'status',
    ];
    public function ujian() {
        return $this->belongsTo(Ujian::class, 'ujian_id');
    }

    public function murid() {
        return $this->belongsTo(User::class, 'murid_id');
    }

    public function jawabanUjians() {
        return $this->hasMany(JawabanUjian::class, 'hasil_ujian_id');
    }
}
