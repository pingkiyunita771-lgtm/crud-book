@extends('layouts.app')

@section('content')
<div class="container">

<h3>Tambah Buku</h3>

<form action="{{ route('books.store') }}" method="POST">
@csrf

<div class="mb-3">
<label>Kategori</label>
<select name="category_id" class="form-control" required>
<option value="">-- Pilih Kategori --</option>
@foreach($categories as $category)
<option value="{{ $category->id }}">
{{ $category->nama_kategori }}
</option>
@endforeach
</select>
</div>

<div class="mb-3">
<label>Judul</label>
<input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
<label>Penulis</label>
<input type="text" name="penulis" class="form-control" required>
</div>

<div class="mb-3">
<label>Tahun Terbit</label>
<input type="number" name="tahun_terbit" class="form-control" required>
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary">
Simpan
</button>

<a href="/books" class="btn btn-secondary">
Kembali
</a>

</form>

</div>
@endsection