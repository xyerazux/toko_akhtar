@extends('layouts.app')
@section('title', 'Tambah Produk')
@section('eyebrow', 'Tambah produk')
@section('content')
    <section class="page-heading form-page-heading"><div><div class="eyebrow">INVENTARIS / PRODUK BARU</div><h1>Tambah produk</h1><p>Isi detail barang yang ingin dicatat di inventaris.</p></div><a href="{{ route('products.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Kembali ke daftar</a></section>
    <section class="form-section"><form action="{{ route('products.store') }}" method="POST">@csrf @include('products.partials.form-fields', ['product' => null])<div class="form-actions"><a href="{{ route('products.index') }}" class="btn-cancel">Batal</a><button type="submit" class="btn btn-primary btn-submit">Simpan produk <i class="bi bi-arrow-right"></i></button></div></form></section>
@endsection
