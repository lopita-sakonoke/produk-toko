<div class="mb-3">
    <label for="nama_produk" class="form-label">Nama Produk</label>
    <input type="text" name="nama_produk" id="nama_produk" class="form-control"
           value="{{ old('nama_produk', $product->nama_produk ?? '') }}">
    @error('nama_produk') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi" class="form-control">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label for="harga" class="form-label">Harga</label>
    <input type="number" name="harga" id="harga" class="form-control"
           value="{{ old('harga', $product->harga ?? '') }}">
    @error('harga') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label for="stok" class="form-label">Stok</label>
    <input type="number" name="stok" id="stok" class="form-control"
           value="{{ old('stok', $product->stok ?? '') }}">
    @error('stok') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label for="gambar" class="form-label">Gambar</label>
    <input type="file" name="gambar" id="gambar" class="form-control">
    @error('gambar') <small class="text-danger">{{ $message }}</small> @enderror

    @if(!empty($product->gambar))
        <div class="mt-2">
            <img src="{{ asset('storage/' . $product->gambar) }}" width="100">
        </div>
    @endif
</div>
