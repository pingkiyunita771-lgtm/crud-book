@extends('layouts.app')

@section('content')

<style>

.header{
    background-image: url("{{ asset('images/istockphoto-1124543177-1024x1024.jpg') }}");
    background-size: cover;
    background-position: center;
    color:white;
    text-align:center;
    padding:80px;
    border-radius:15px;
}

.title{
    text-align:center;
    margin-top:30px;
    font-weight:bold;
}

.book-container{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:20px;
    margin-top:40px;
}

.book-card{
    width:260px;
    background:white;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,0.15);
    overflow:hidden;
}

.book-card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

.card-body{
    padding:15px;
}

.year-badge{
    background:#2d8cf0;
    color:white;
    padding:4px 10px;
    border-radius:20px;
    font-size:12px;
}

.detail-btn{
    display:inline-block;
    margin-top:10px;
    padding:6px 12px;
    background:#2d8cf0;
    color:white;
    border-radius:20px;
    font-size:12px;
    text-decoration:none;
}

</style>


<div class="header">
    <h1>Library System</h1>
    <p>Manage your books easily</p>
</div>

<h2 class="title">Books Collection</h2>

<div class="book-container">

@foreach($books as $book)

<div class="book-card">

    {{-- 🔥 FIX GAMBAR PALING AMAN --}}
    @php
        $img = 'istockphoto-1124543177-1024x1024.jpg'; // default

        if(!empty($book->image) && file_exists(public_path('images/'.$book->image))){
            $img = $book->image;
        }
    @endphp

    <img src="{{ asset('images/'.$img) }}">

    <div class="card-body">

        <h3>{{ $book->judul }}</h3>

        <p><b>Author:</b> {{ $book->penulis }}</p>

        <p>
            <b>Year:</b>
            <span class="year-badge">{{ $book->tahun_terbit }}</span>
        </p>

        <p style="font-size:13px; color:#555;">
            {{ $book->description ?? 'Tidak ada deskripsi' }}
        </p>

        <a href="#" class="detail-btn">Detail</a>

    </div>

</div>

@endforeach

</div>

@endsection