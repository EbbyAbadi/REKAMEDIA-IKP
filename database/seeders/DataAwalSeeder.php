<?php
namespace Database\Seeders;

use App\Models\{Kategori, Platform, User};
use Illuminate\Database\Seeder;

class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'staff', 'pimpinan'] as $role) {
            User::firstOrCreate(
                ['email' => "$role@ntb.test"],
                ['name' => ucfirst($role), 'password' => 'password123', 'role' => $role]
            );
        }
        foreach (['Website', 'Instagram', 'TikTok', 'YouTube', 'Facebook'] as $nama) {
            Platform::firstOrCreate(['nama_platform' => $nama]);
        }
        foreach (['Berita Pimpinan', 'Layanan Publik', 'Infografis', 'Siaran Pers'] as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }
    }
}