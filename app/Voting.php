<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Voting extends Model
{
    protected $table = 'voting';
    protected $fillable = [
        'user_id',
        'kandidat_id',
        'is_delete'
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function kandidat()
    {
        return $this->belongsTo('App\Kandidat');
    }
}
