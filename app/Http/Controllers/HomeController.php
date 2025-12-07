<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Pribadi;
use App\Models\Progdi;

class HomeController extends Controller
{
    public function index()
    {
        // Hitung jumlah data
        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahPribadi = Pribadi::count();
        $jumlahProgdi = Progdi::count();

        // Data untuk chart
        $data = [
            'labels' => ['Mahasiswa Terdaftar', 'Data Pribadi', 'Program Studi'],
            'data' => [$jumlahMahasiswa, $jumlahPribadi, $jumlahProgdi]
        ];

        // PANGGIL VIEW YANG BENAR
        return view('home.index', compact('data'));
    }
}
