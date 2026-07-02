<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Seed akun petugas default langsung dari migration,
 * sehingga langsung siap pakai setelah php artisan migrate.
 *
 * Akun default:
 *   username : petugas
 *   password : petugas123
 *   role     : petugas
 *
 * PENTING: Ganti password ini setelah deployment pertama!
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->insert([
            'nik'        => '0000000000000001',
            'nama'       => 'Petugas Default',
            'username'   => 'petugas',
            'password'   => Hash::make('petugas123'),
            'telp'       => '081234567890',
            'role'       => 'petugas',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('users')->where('username', 'petugas')->delete();
    }
};
