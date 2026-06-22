<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HasilTopsis extends Model
{
    use HasFactory;

    protected $table = 'hasil_topsis';

    protected $fillable = [
        'mahasiswa_id', 'nilai_preferensi', 'ranking',
        'direkomendasikan', 'd_plus', 'd_minus',
    ];

    protected $casts = [
        'direkomendasikan' => 'boolean',
        'nilai_preferensi' => 'float',
        'd_plus'  => 'float',
        'd_minus' => 'float',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
