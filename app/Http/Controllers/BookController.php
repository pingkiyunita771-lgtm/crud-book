<?php

namespace App\Http\Controllers;

class BookController extends Controller
{
    public function index()
    {
        if (!session('user')) {
            return redirect('/');
        }

        return view('books.index');
    }
}