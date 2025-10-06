<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cabang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'nama'        => 'Super Admin',
            'email'       => 'superadmin@gmail.com',
            'nomor_induk' => '012025040001', 
            'no_telepon'  => '085713333394',
            'role'        => 'super_admin',
            'alamat'      => 'Jalan Rambutan, Cilacap',
            'password'    => Hash::make('password'),
            'foto'        => 'profile.png',
            'cabang_id'   => null,
        ]);

        // Admin untuk setiap cabang
        $cabangs = Cabang::all();
        $counter = 1;

        foreach ($cabangs as $cabang) {
            // format nomor induk: 02 + YYYYMM + 3 digit urut
            $nomorInduk = '02' . now()->format('Ym') . str_pad($counter, 3, '0', STR_PAD_LEFT);

            // email aman (tanpa spasi, lowercase)
            $email = strtolower(str_replace(' ', '', $cabang->nama_cabang)) . 'sci@gmail.com';

            User::create([
                'nama'        => 'Admin ' . $cabang->nama_cabang,
                'email'       => $email,
                'nomor_induk' => $nomorInduk,
                'no_telepon'  => '0812345678' . str_pad($counter, 2, '0', STR_PAD_LEFT),
                'role'        => 'admin',
                'alamat'      => $cabang->alamat_cabang,
                'password'    => Hash::make('password'),
                'foto'        => 'profile.png',
                'cabang_id'   => $cabang->id,
            ]);

            $counter++;
        }
    }
}
