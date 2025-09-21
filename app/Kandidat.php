<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Kandidat extends Model
{
    protected $table = 'kandidat';
    protected $fillable = [
        'nomor_urut',
        'nama',
        'visi',
        'misi',
        'foto',
        'is_delete'
    ];

    public function getCardClass()
    {
        if (($this->nomor_urut % 3) == 1) {
            $classs = 'warning';
        } elseif (($this->nomor_urut % 3) == 2) {
            $classs = 'success';
        } elseif (($this->nomor_urut % 3) == 0) {
            $classs = 'secondary';
        }

        return $classs;
    }
}
