<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $fillable = [
        'user_id',
        'kode',
        'nama',
        'is_delete'
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    static function getKodeGuru()
    {
        $prefix = 'TCH';
        $counter = 0;
        $digit = 4;
        $last_record = Guru::where('is_delete', false)->where('kode', 'like', '%' . $prefix . '%')->orderBy('id', 'desc')->first();
        if ($last_record && strlen($last_record->kode) == 7) {
            $counter = (int)substr($last_record->kode, 3, 4);
        }
        $no = sprintf("%0{$digit}d", $counter + 1);
        return $prefix . $no;
    }
}
