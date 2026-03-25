@extends('layouts.app')

@section('content')

<h2 style="text-align:center;">Tambah Buku</h2>

<form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" style="width:300px; margin:auto;">
@csrf
<form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
<label>Kategori</label>
<select name="category_id">
@foreach($categories as $c)
<option value="{{ $c->id }}">{{ $c->name }}</option>
@endforeach
</select>

<label>Judul</label>
<input type="text" name="judul">

<label>Penulis</label>
<input type="text" name="penulis">

<label>Tahun</label>
<input type="text" name="tahun_terbit">

<label>Stok</label>
<input type="number" name="stok">

<label>Gambar</label>
<input type="file" name="image">

<button type="submit">Simpan</button>

</form>

@endsection