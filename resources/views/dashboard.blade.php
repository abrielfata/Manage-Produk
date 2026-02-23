@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">Dashboard</div>
        <div class="page-subtitle">Selamat datang, Admin. Berikut ringkasan data produk.</div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div>
            <div class="stat-value">{{ $totalProduk }}</div>
            <div class="stat-label">Total Produk</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏷️</div>
        <div>
            <div class="stat-value">{{ $totalKategori }}</div>
            <div class="stat-label">Kategori</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div>
            <div class="stat-value">{{ $totalStok }}</div>
            <div class="stat-label">Total Stok</div>
        </div>
    </div>
</div>

<div class="card">
    <div style="font-size:15px; font-weight:700; margin-bottom:16px;">Aksi Cepat</div>
    <div class="action-row">
        <a href="{{ route('produk.index') }}" class="btn btn-primary">📋 Kelola Produk</a>
        <a href="{{ route('produk.create') }}" class="btn btn-success">➕ Tambah Produk</a>
        <a href="{{ route('produk.exportPdf') }}" class="btn btn-secondary">📄 Export PDF</a>
    </div>
</div>

@endsection