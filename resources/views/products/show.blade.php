@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
    <h1>Detail Produk</h1>

    <div class="card">
        <div class="card-body">
            @if($product->gambar)
                <img src="{{ asset('storage/' . $product->gambar) }}" class="mb-3" width="200">
            @endif

            <h3>{{ $product->nama_produk }}</h3>
            <p>{{ $product->deskripsi }}</p>
            <p><strong>Harga:</strong> Rp{{ number_format($product->harga, 0, ',', '.') }}</p>
            <p><strong>Stok:</strong> {{ $product->stok }}</p>

            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
