<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const CATEGORIES = [
        'Makanan',
        'Minuman',
        'Alat Tulis',
        'Elektronik',
        'Lainnya',
    ];

    public function index(): View
    {
        $products = Product::latest()->get();

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = self::CATEGORIES;

        return view('products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        Product::create($request->only([
            'kode_produk',
            'nama_produk',
            'kategori',
            'harga',
            'stok',
            'deskripsi',
        ]));

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $categories = self::CATEGORIES;

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($request->only([
            'kode_produk',
            'nama_produk',
            'kategori',
            'harga',
            'stok',
            'deskripsi',
        ]));

        return redirect()
            ->route('products.index')
            ->with('success', 'Perubahan produk berhasil disimpan.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
