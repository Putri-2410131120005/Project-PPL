<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanPendampinganGpk extends Model
{
    protected $table = 'catatan_pendampingan_gpk';
    protected $primaryKey = 'id_catatan_pendampingan_gpk';
    public $timestamps = false;

    protected $fillable = [
        'id_siswa',
        'id_gpk',
        'tanggal_catatan',
        'catatan',
        'tindak_lanjut',
    ];

    protected function casts(): array
    {
        return ['tanggal_catatan' => 'date'];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function gpk(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_gpk', 'id_pengguna');
    }
}
