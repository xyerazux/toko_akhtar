<div class="form-grid">
    <div class="field-group">
        <label for="kode_produk">Kode produk</label>
        <input type="text" class="form-control" id="kode_produk" name="kode_produk" maxlength="20" placeholder="Contoh: PRD-001" value="{{ old('kode_produk', $product?->kode_produk) }}">
        <small>Kode unik untuk identifikasi produk.</small>
    </div>
    <div class="field-group">
        <label for="nama_produk">Nama produk</label>
        <input type="text" class="form-control" id="nama_produk" name="nama_produk" maxlength="100" placeholder="Masukkan nama produk" value="{{ old('nama_produk', $product?->nama_produk) }}">
    </div>
    <div class="field-group">
        <label for="kategori">Kategori</label>
        <select class="form-select" id="kategori" name="kategori">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" {{ old('kategori', $product?->kategori) === $category ? 'selected' : '' }}>{{ $category }}</option>
            @endforeach
        </select>
    </div>
    <div class="field-group">
        <label for="harga">Harga (Rp)</label>
        <div class="input-with-prefix"><span>Rp</span><input type="number" min="0" class="form-control" id="harga" name="harga" placeholder="0" value="{{ old('harga', $product?->harga) }}"></div>
    </div>
    <div class="field-group">
        <label for="stok">Jumlah stok</label>
        <div class="input-with-suffix"><input type="number" min="0" class="form-control" id="stok" name="stok" placeholder="0" value="{{ old('stok', $product?->stok ?? 0) }}"><span>unit</span></div>
    </div>
    <div class="field-group field-full">
        <label for="deskripsi">Deskripsi <span class="optional-label">Opsional</span></label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Tambahkan keterangan singkat mengenai produk...">{{ old('deskripsi', $product?->deskripsi) }}</textarea>
    </div>
</div>
