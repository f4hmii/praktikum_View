<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            [
                'nim' => '2022001',
                'nama' => 'Fahmi Ramadhan',
                'prodi' => 'Informatika',
                'sks' => 130,
                'ipk' => 3.75,
            ],
            [
                'nim' => '2022002',
                'nama' => 'Budi Santoso',
                'prodi' => 'Sistem Informasi',
                'sks' => 70,
                'ipk' => 3.20,
            ],
            [
                'nim' => '2022003',
                'nama' => 'Ani Lestari',
                'prodi' => 'Informatika',
                'sks' => 150,
                'ipk' => 3.90,
            ]
        ];

        return view('index', compact('mahasiswa'));
    }
}
