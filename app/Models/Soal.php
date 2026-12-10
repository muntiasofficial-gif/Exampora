<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    use HasFactory;
    protected $fillable = [
        'ujian_id',
        'pertanyaan',
        'jenis_soal',
        'pilihan_a',        
        'pilihan_b',        
        'pilihan_c',        
        'pilihan_d',        
        'kunci_jawaban',
    ];
    public function ujian() {
        return $this->belongsTo(Ujian::class, 'Ujian_id');
    }
}
