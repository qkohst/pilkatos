<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
   protected $table = 'user';
    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'status',
        'is_voted',
        'is_delete'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getLevelUserAttribute()
    {
        if ($this->role == 1) {
            $level_user = 'Administrator';
        } elseif ($this->role == 2) {
            $level_user = 'Guru';
        } elseif ($this->role == 3) {
            $level_user = 'Siswa';
        }

        return $level_user;
    }

    public function getStatusUserAttribute()
    {
        if ($this->status == 1) {
            $status_str = 'Aktif';
        } elseif ($this->status == 0) {
            $status_str = 'Non Aktif';
        }
        return $status_str;
    }

    public function getInisialAttribute()
    {
        $nama = trim($this->nama);
        
        if (empty($nama)) {
            return '';
        }

        $words = preg_split('/\s+/', $nama);
        
        if (count($words) === 1) {
            // Jika hanya satu kata, ambil 2 karakter pertama
            return strtoupper(substr($nama, 0, 2));
        }
        
        // Ambil inisial dari kata pertama dan terakhir
        $firstInitial = strtoupper(substr($words[0], 0, 1));
        $lastInitial = strtoupper(substr(end($words), 0, 1));
        
        return $firstInitial . $lastInitial;
    }
}
