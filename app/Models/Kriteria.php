<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kriteria extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama', 'bobot', 'jenis', 'satuan', 'keterangan'];

    protected $casts = [
        'bobot' => 'float',
    ];

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }
}
