<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\rak_buku;
use App\Models\buku;
use App\Models\peminjaman;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name'=>'kahfi',
            'email'=>'kahfi@gmail.com',
            'password'=>bcrypt('kahfi123'),
        ]);

         rak_buku::create([
        'name' => 'Rak A1',
        'lokasi' => 'Baris Depan'
         ]);

         rak_buku::create([
        'name' => 'Rak A2',
        'lokasi' => 'Baris Tengah'
         ]);

         rak_buku::create([
        'name' => 'Rak A3',
        'lokasi' => 'Baris Belakang'
         ]);

       $buku = Buku::create([
        'rak_buku_id' => 1 , 
        'judul' => 'Belajar Laravel',
        'penulis' => 'Programmer',
        'isbn' => '1234567890123',
        'tahun_terbit' => 2026,
        'sampul_buku'=>'images/1',
        'status' => 'tersedia',
        
         ]);

       $buku = Buku::create([
        'rak_buku_id' => 1 , 
        'judul' => 'Belajar React',
        'penulis' => 'Programmer',
        'isbn' => '12345779324',
        'tahun_terbit' => 2024,
        'sampul_buku'=>'images/2',
        'status' => 'tersedia',
        
         ]);

        $buku = Buku::create([
        'rak_buku_id' => 2 , 
        'judul' => 'Cara bangun bisnis',
        'penulis' => 'alexander',
        'isbn' => '12345674456',
        'tahun_terbit' => 2026,
        'sampul_buku'=>'images/3',
        'status' => 'tersedia',
        
         ]);

         Peminjaman::create([
        'user_id' => 1, 
        'buku_id' => $buku->id,
        'tanggal_peminjaman' => now(),
        'batas_waktu' => now()->addDays(7),
    ]);


    }
}
