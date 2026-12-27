<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SettingKunjungan extends Model
{
    protected $table = 'setting_kunjungan';

    protected $fillable = [
        'karyawan_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
        ];
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }
}