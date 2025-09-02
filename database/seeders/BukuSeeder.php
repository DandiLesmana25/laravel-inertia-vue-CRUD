<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buku = [
            ['judul' => "belajar docker pemula",
              'pengarang' => 'ucup surucup',
              'tahun_terbit' => '2025',
              'created_at' => now(),
              'updated_at' => now()
        ],
            ['judul' => "belajar kubernetes pemula",
              'pengarang' => 'ucup ganteng',
              'tahun_terbit' => '2025',
              'created_at' => now(),
              'updated_at' => now()
        ],
            ['judul' => "belajar php pemula",
              'pengarang' => 'ucup surucup',
              'tahun_terbit' => '2025',
              'created_at' => now(),
              'updated_at' => now()
        ],
        ];

        DB::table('buku')->insert($buku);
    }
}
