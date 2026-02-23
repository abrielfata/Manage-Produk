@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">›</span>
    <a href="{{ route('produk.index') }}">Data Produk</a>
    <span class="breadcrumb-sep">›</span>
    <span>Edit Produk</span>
</div>

<div class="page-header">
    <div>
        <div class="page-title">Edit Produk</div>
        <div class="page-subtitle">Ubah informasi produk yang sudah ada</div>
    </div>
</div>

<div class="card" style="max-width:600px;">
    <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label class="form-label">Nama Produk <span>*</span></label>
            <input type="text" name="nama_produk" class="form-control @error('nama_produk') input-error @enderror"
                value="{{ old('nama_produk', $produk->nama_produk) }}" required>
            @error('nama_produk')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Kategori <span>*</span></label>
            <input type="text" name="kategori" class="form-control @error('kategori') input-error @enderror"
                value="{{ old('kategori', $produk->kategori) }}" required>
            @error('kategori')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Harga (Rp) <span>*</span></label>
            <input type="number" name="harga" class="form-control @error('harga') input-error @enderror"
                value="{{ old('harga', $produk->harga) }}" required>
            @error('harga')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Stok <span>*</span></label>
            <input type="number" name="stok" class="form-control @error('stok') input-error @enderror"
                value="{{ old('stok', $produk->stok) }}" required>
            @error('stok')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Gambar Produk</label>
            @if($produk->gambar)
                <div style="margin-bottom:10px;">
                    <img src="{{ asset('uploads/' . $produk->gambar) }}"
                         style="width:100px; height:100px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                    <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">Gambar saat ini</div>
                </div>
            @endif
                <input type="file" name="gambar" class="form-control" accept="image/*" value="{{ old('gambar') }}">
                @error('gambar')
                    <div class="form-error">⚠ {{ $message }}</div>
                @enderror
            <small style="color:var(--text-muted); font-size:12px;">Kosongkan jika tidak ingin mengganti gambar</small>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-warning">💾 Update Produk</button>
            <a href="{{ route('produk.index') }}" class="btn btn-secondary">✕ Batal</a>
        </div>
    </form>
</div>

@endsection