<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SettingGlobal extends Model
{
    protected $table = 'setting_global';
    protected $fillable = [
        'nama_sekolah',
        'logo',
        'periode',
        'waktu_pemilihan_mulai',
        'waktu_pemilihan_selesai',
    ];
}
