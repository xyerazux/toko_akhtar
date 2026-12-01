@extends('layouts.app')
@section('title', 'Edit Produk')
@section('eyebrow', 'Edit produk')
@section('content')
    <section class="page-heading form-page-heading"><div><div class="eyebrow">INVENTARIS / PERBARUI DATA</div><h1>Edit produk</h1><p>Perbarui informasi untuk <strong>{{ $product->nama_produk }}</strong>.</p></div><a href="{{ route('products.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Kembali ke daftar</a></section>
    <section class="form-section"><form action="{{ route('products.update', $product) }}" method="POST">@csrf @method('PUT') @include('products.partials.form-fields', ['product' => $product])<div class="form-actions"><a href="{{ route('products.index') }}" class="btn-cancel">Batal</a><button type="submit" class="btn btn-primary btn-submit">Simpan perubahan <i class="bi bi-arrow-right"></i></button></div></form></section>
@endsection
