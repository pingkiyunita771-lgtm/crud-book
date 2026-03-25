<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = [
            (object)[
                'judul' => 'Aku dan Kamu',
                'penulis' => 'Pingkiee Yunita',
                'tahun_terbit' => 2001,
                'image' => 'istockphoto-1124543177-1024x1024.jpg'
            ],
            (object)[
                'judul' => 'Aku yang Salah',
                'penulis' => 'Pincky',
                'tahun_terbit' => 1999,
                'image' => 'istockphoto-2000662423-1024x1024.jpg'
            ],
            (object)[
                'judul' => 'Apa Artinya Aku Dimatamu',
                'penulis' => 'Pinkkk',
                'tahun_terbit' => 1997,
                'image' => 'istockphoto-2241999534-1024x1024.jpg'
            ],
            (object)[
                'judul' => 'Sains Modern',
                'penulis' => 'Pingkiee Yunita',
                'tahun_terbit' => 2000,
                'image' => 'jared-craig-HH4WBGNylc-unsplash.jpg'
            ],
        ];

        return view('books.index', compact('books'));
    }
}