@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="breadcrumb-sep">›</span>
    <span>Data Produk</span>
</div>

<div class="page-header">
    <div>
        <div class="page-title">Data Produk</div>
        <div class="page-subtitle">
            @if($search)
                Hasil pencarian "{{ $search }}" — {{ $produk->total() }} produk ditemukan
            @else
                {{ $produk->total() }} produk terdaftar
            @endif
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success" id="alert-box">
        <span class="alert-icon">✓</span>
        <span>{{ session('success') }}</span>
        <button class="alert-close" onclick="document.getElementById('alert-box').remove()">✕</button>
    </div>
@endif

<div class="card">
    {{-- Search + Sort Form --}}
    <form method="GET" action="{{ route('produk.index') }}" style="margin-bottom:16px;">
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <input type="text" name="search" class="form-control"
                placeholder="Cari nama produk atau kategori..."
                value="{{ $search ?? '' }}"
                style="max-width:320px;">
            <select name="sort" class="form-control" style="max-width:160px;">
                <option value="created_at" {{ $sort == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                <option value="nama_produk" {{ $sort == 'nama_produk' ? 'selected' : '' }}>Nama</option>
                <option value="harga" {{ $sort == 'harga' ? 'selected' : '' }}>Harga</option>
                <option value="stok" {{ $sort == 'stok' ? 'selected' : '' }}>Stok</option>
            </select>
            <select name="order" class="form-control" style="max-width:130px;">
                <option value="asc" {{ $order == 'asc' ? 'selected' : '' }}>A → Z</option>
                <option value="desc" {{ $order == 'desc' ? 'selected' : '' }}>Z → A</option>
            </select>
            <button type="submit" class="btn btn-primary">🔍 Cari</button>
            @if($search)
                <a href="{{ route('produk.index') }}" class="btn btn-secondary">✕ Reset</a>
            @endif
        </div>
    </form>

    <div class="action-row">
        <a href="{{ route('produk.create') }}" class="btn btn-primary">➕ Tambah Produk</a>
        <a href="{{ route('produk.exportPdf') }}" class="btn btn-success">📄 Export PDF</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produk as $key => $item)
                <tr>
                    <td>{{ $produk->firstItem() + $key }}</td>
                    <td>
                        {{-- J.620100.030.02 — Multimedia: accessor image_url --}}
                        <img src="{{ $item->image_url }}"
                             style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border);">
                    </td>
                    <td><strong>{{ $item->nama_produk }}</strong></td>
                    <td><span class="badge badge-blue">{{ $item->kategori }}</span></td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>
                        <div class="td-actions">
                            <a href="{{ route('produk.edit', $item->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                            <form action="{{ route('produk.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus produk ini?')" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:30px; color:var(--text-muted);">
                        Belum ada produk. <a href="{{ route('produk.create') }}">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- J.620100.022.02 — Pagination --}}
    @if($produk->hasPages())
        <div style="margin-top:20px; display:flex; align-items:center; justify-content:space-between;">
            <div style="font-size:13px; color:var(--text-muted);">
                Menampilkan {{ $produk->firstItem() }}–{{ $produk->lastItem() }} dari {{ $produk->total() }} produk
            </div>
            <div style="display:flex; gap:6px;">
                @if($produk->onFirstPage())
                    <span class="btn btn-secondary btn-sm" style="opacity:0.4; cursor:not-allowed;">‹ Prev</span>
                @else
                    <a href="{{ $produk->previousPageUrl() }}&search={{ $search }}&sort={{ $sort }}&order={{ $order }}" class="btn btn-secondary btn-sm">‹ Prev</a>
                @endif

                @foreach($produk->getUrlRange(1, $produk->lastPage()) as $page => $url)
                    @if($page == $produk->currentPage())
                        <span class="btn btn-primary btn-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}&search={{ $search }}&sort={{ $sort }}&order={{ $order }}" class="btn btn-secondary btn-sm">{{ $page }}</a>
                    @endif
                @endforeach

                @if($produk->hasMorePages())
                    <a href="{{ $produk->nextPageUrl() }}&search={{ $search }}&sort={{ $sort }}&order={{ $order }}" class="btn btn-secondary btn-sm">Next ›</a>
                @else
                    <span class="btn btn-secondary btn-sm" style="opacity:0.4; cursor:not-allowed;">Next ›</span>
                @endif
            </div>
        </div>
    @endif
</div>

<script>
    setTimeout(() => {
        const alert = document.getElementById('alert-box');
        if (alert) {
            alert.style.transition = 'opacity 0.4s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 400);
        }
    }, 3000);
</script>

@endsection