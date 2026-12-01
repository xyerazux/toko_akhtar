@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('eyebrow', 'Ringkasan')

@section('content')
    <section class="page-heading">
        <div>
            <div class="eyebrow">INVENTARIS TOKO</div>
            <h1>Daftar produk</h1>
            <p>Semua barang yang tersimpan di inventaris tokomu.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary btn-add"><i class="bi bi-plus-lg"></i> Produk baru</a>
    </section>

    <section class="overview-strip" aria-label="Ringkasan inventaris">
        <div class="overview-item"><span class="overview-label">Total produk</span><strong>{{ number_format($products->count(), 0, ',', '.') }}</strong></div>
        <div class="overview-item"><span class="overview-label">Total stok</span><strong>{{ number_format($products->sum('stok'), 0, ',', '.') }} <small>unit</small></strong></div>
        <div class="overview-item"><span class="overview-label">Kategori terpakai</span><strong>{{ $products->pluck('kategori')->unique()->count() }}</strong></div>
    </section>

    <section class="table-section">
        <div class="section-heading"><div><h2>Semua produk <span>({{ $products->count() }})</span></h2><p>Data terbaru ditampilkan lebih dahulu.</p></div></div>
        @if ($products->isEmpty())
            <div class="empty-state"><span class="empty-emoji">📦</span><h3>Belum ada data produk</h3><p>Daftar ini masih kosong. Tambahkan produk pertama untuk memulai.</p><a href="{{ route('products.create') }}" class="text-link">Tambah produk <i class="bi bi-arrow-right"></i></a></div>
        @else
            <div class="table-responsive">
                <table class="table product-table align-middle mb-0">
                    <thead><tr><th>NO.</th><th>KODE</th><th>NAMA PRODUK</th><th>KATEGORI</th><th>HARGA</th><th>STOK</th><th class="text-end">AKSI</th></tr></thead>
                    <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td class="row-number">{{ $loop->iteration }}</td>
                            <td><span class="product-code">{{ $product->kode_produk }}</span></td>
                            <td><strong class="product-name">{{ $product->nama_produk }}</strong></td>
                            <td><span class="category-text">{{ $product->kategori }}</span></td>
                            <td class="price-cell">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td><span class="stock-value {{ $product->stok <= 5 ? 'stock-low' : '' }}">{{ number_format($product->stok, 0, ',', '.') }}</span></td>
                            <td class="text-end"><div class="action-group"><a href="{{ route('products.edit', $product) }}" class="action-link" aria-label="Edit {{ $product->nama_produk }}" title="Edit"><i class="bi bi-pencil"></i></a><form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk {{ addslashes($product->nama_produk) }}?')">@csrf @method('DELETE')<button type="submit" class="action-link delete-link" aria-label="Hapus {{ $product->nama_produk }}" title="Hapus"><i class="bi bi-trash3"></i></button></form></div></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="table-foot"><span>Menampilkan {{ $products->count() }} produk</span><span>Inventaris toko</span></div>
        @endif
    </section>
@endsection
