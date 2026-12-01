<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

// Helper (di luar modul): membuat akun uji lokal, setara langkah Tinker di modul.
class AkunUjiSeeder extends Seeder
{
    public function run(): void
    {
        $punyaRole = Schema::hasColumn("users", "role");

        $admin = User::updateOrCreate(
            ["email" => "mahasiswa@example.test"],
            ["name" => "Mahasiswa Praktikum", "password" => Hash::make("LatihanWeb123!")]
        );
        $pembaca = User::updateOrCreate(
            ["email" => "pembaca@example.test"],
            ["name" => "Pembaca Uji", "password" => Hash::make("BacaWeb123!")]
        );

        if ($punyaRole) {
            $admin->role = "admin";
            $admin->save();
            $pembaca->role = "pembaca";
            $pembaca->save();
        }
    }
}
