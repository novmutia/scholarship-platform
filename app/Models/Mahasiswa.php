<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = ['nim', 'nama', 'prodi', 'semester', 'email'];

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function hasilTopsis()
    {
        return $this->hasOne(HasilTopsis::class);
    }
}
