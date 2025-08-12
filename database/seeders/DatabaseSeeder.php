<?php

namespace Database\Seeders;

use App\Models\Poli;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Kosongkan dulu isi tabel poli
        Poli::truncate();

        // Seed data poli tetap. Ini dilakukan agar data poli tidak terduplikat
        $polis = [
            ['no_poli' => 10001, 'nama' => 'Umum', 'biaya' => 75000, 'keterangan' => 'Poli umum untuk pemeriksaan awal.'],
            ['no_poli' => 10002, 'nama' => 'Kandungan', 'biaya' => 120000, 'keterangan' => 'Pelayanan untuk ibu hamil dan kandungan.'],
            ['no_poli' => 10003, 'nama' => 'Gigi', 'biaya' => 100000, 'keterangan' => 'Pelayanan kesehatan gigi dan mulut.'],
            ['no_poli' => 10004, 'nama' => 'Anak', 'biaya' => 90000, 'keterangan' => 'Pemeriksaan untuk anak-anak.'],
        ];

        foreach ($polis as $poli) {
            Poli::create($poli);
        }


        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // \App\Models\Pasien::factory(50)->create();
        // \App\Models\Daftar::factory(50)->create();
    }
}