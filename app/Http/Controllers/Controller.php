<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index()
    {
        $pilihanRedaksi = collect([
            (object) [
                'title' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Asperiores rem ea eius deleniti magnam porro dicta neque veritatis illo accusantium?',

                'slug' => '#',

                'image' => 'wallpaper.png',

                'created_at' => now(),

                'reading_time' => 5,

                'category' => (object) ['name' => 'EKONOMI', 'slug' => 'ekonomi']
            ],

        ]);

        return view('home', compact('pilihanRedaksi'));
    }
}
