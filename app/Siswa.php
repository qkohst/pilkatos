<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = [
        'user_id',
        'nisn',
        'nama',
        'kelas',
        'is_delete'
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    static function getNISN()
    {
        $prefix = 'STD';
        $counter = 0;
        $digit = 4;
        $last_record = Siswa::where('is_delete', false)->where('nisn', 'like', '%' . $prefix . '%')->orderBy('id', 'desc')->first();
        if ($last_record && strlen($last_record->nisn) == 7) {
            $counter = (int)substr($last_record->nisn, 3, 4);
        }
        $no = sprintf("%0{$digit}d", $counter + 1);
        return $prefix . $no;
    }
}
