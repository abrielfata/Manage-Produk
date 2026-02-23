@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">›</span>
    <a href="{{ route('produk.index') }}">Data Produk</a>
    <span class="breadcrumb-sep">›</span>
    <span>Tambah Produk</span>
</div>

<div class="page-header">
    <div>
        <div class="page-title">Tambah Produk</div>
        <div class="page-subtitle">Isi form berikut untuk menambahkan produk baru</div>
    </div>
</div>

<div class="card" style="max-width:600px;">
    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label class="form-label">Nama Produk <span>*</span></label>
            <input type="text" name="nama_produk" class="form-control @error('nama_produk') input-error @enderror"
                placeholder="Contoh: Laptop ASUS VivoBook" value="{{ old('nama_produk') }}" required>
            @error('nama_produk')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Kategori <span>*</span></label>
            <input type="text" name="kategori" class="form-control @error('kategori') input-error @enderror"
                placeholder="Contoh: Elektronik" value="{{ old('kategori') }}" required>
            @error('kategori')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Harga (Rp) <span>*</span></label>
            <input type="number" name="harga" class="form-control @error('harga') input-error @enderror"
                placeholder="Contoh: 8500000" value="{{ old('harga') }}" required>
            @error('harga')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Stok <span>*</span></label>
            <input type="number" name="stok" class="form-control @error('stok') input-error @enderror"
                placeholder="Contoh: 10" value="{{ old('stok') }}" required>
            @error('stok')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Gambar Produk</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            @error('gambar')
                <div class="form-error">⚠ {{ $message }}</div>
            @enderror
            <small style="color:var(--text-muted); font-size:12px;">Format: JPG, PNG. Maksimal 2MB</small>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Simpan Produk</button>
            <a href="{{ route('produk.index') }}" class="btn btn-secondary">✕ Batal</a>
        </div>
    </form>
</div>

@endsection