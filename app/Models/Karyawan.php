<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $primaryKey = 'id_karyawan';

    protected $fillable = [
        'nama_lengkap',
        'lokasi_penempatan',
    ];

    /**
     * Relasi ke tabel absensi.
     */
    public function absensi(): HasMany
    {
        return $this->hasMany(
            Absensi::class,
            'id_karyawan',
            'id_karyawan'
        );
    }
}
