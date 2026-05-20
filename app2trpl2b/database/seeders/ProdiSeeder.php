<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('prodis')->insert([
            [
                'kode_prodi' => 'TRPL',
                'nama_prodi' => 'Teknologi Rekayasa Perangkat Lunak',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_prodi' => 'MI',
                'nama_prodi' => 'Manajemen Informatika',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_prodi' => 'TK',
                'nama_prodi' => 'Teknik Komputer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
