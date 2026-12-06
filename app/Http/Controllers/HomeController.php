<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pilihanRedaksi = collect([
            (object) [
                'title' => 'Menata ulang perjalanan kota, mendekatkan warga ke transportasi publik',

                'content' => 'Integrasi antarmoda bukan sekadar menyambungkan rute. Ada soal akses, waktu, dan pengalaman warga yang perlu didengar.',

                'slug' => '#',

                'image' => 'img/wallpaper.png',

                'created_at' => now(),

                'reading_time' => 5,

                'name' => 'Dimas Wahyu Nugroho',

                'category' => (object) ['name' => 'EKONOMI', 'slug' => 'ekonomi']
            ],

            (object) [
                'title' => 'Dari atap pabrik, energi bersih mulai mengambil peran',

                'slug' => '#',

                'image' => 'img/wallpaper.png',

                'created_at' => now(),

                'reading_time' => 5,

                'name' => 'Dimas Wahyu Nugroho',

                'category' => (object) ['name' => 'EKONOMI', 'slug' => 'ekonomi']
            ],

            (object) [
                'title' => 'Ruang belajar baru di era kecerdasan buatan',

                'slug' => '#',

                'image' => 'img/wallpaper.png',

                'created_at' => now(),

                'reading_time' => 5,

                'name' => 'Dimas Wahyu Nugroho',

                'category' => (object) ['name' => 'EKONOMI', 'slug' => 'ekonomi']
            ],
        ]);

        return view('home', compact('pilihanRedaksi'));
    }
}
