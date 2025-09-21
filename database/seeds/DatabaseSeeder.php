<?php

use App\User;
use App\SettingGlobal;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UserSeeder::class);
        User::create([
            'nama' => 'Admin',
            'username' => 'adminpilkatos@mail.com',
            'password' => bcrypt('admin123456'),
            'role' => '1',
        ]);

        SettingGlobal::create([
            'nama_sekolah' => 'SMA Negeri 1 Contoh',
            'logo' => 'default_logo.png',
            'periode' => '2024/2025',
            'waktu_pemilihan_mulai' => '2024-10-01 08:00:00',
            'waktu_pemilihan_selesai' => '2024-10-07 16:00:00',
        ]);
    }
}
