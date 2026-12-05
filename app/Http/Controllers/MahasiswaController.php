<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    //
    public function index ()
    {
        $mahasiswa = [
            'nim' => '251011700245',
            'nama' => 'Ica Madinah',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas pamulang',
            'email' => 'icamadinah@gmail.com',
            'status' => 'aktif',
        ];

        return view('mahasiswa', compact('mahasiswa'));
    }
}
