<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $sort    = $request->input('sort', 'created_at');
        $order   = $request->input('order', 'desc');

        // Validasi kolom sort agar aman
        $allowedSort = ['nama_produk', 'kategori', 'harga', 'stok', 'created_at'];
        if (!in_array($sort, $allowedSort)) $sort = 'created_at';

        $produk = Produk::search($search)
                        ->orderBy($sort, $order)
                        ->paginate(10);

        return view('produk.index', compact('produk', 'search', 'sort', 'order'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except(['gambar', '_token']);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            try {
                $file->move(public_path('uploads'), $filename);
                $data['gambar'] = $filename;
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->withErrors(['gambar' => 'Gagal menyimpan gambar: '.$e->getMessage()]);
            }
        }

        Produk::create($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except(['gambar', '_token', '_method']);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            try {
                $file->move(public_path('uploads'), $filename);
                // hapus gambar lama setelah berhasil menyimpan yang baru
                if ($produk->gambar && file_exists(public_path('uploads/' . $produk->gambar))) {
                    @unlink(public_path('uploads/' . $produk->gambar));
                }
                $data['gambar'] = $filename;
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->withErrors(['gambar' => 'Gagal menyimpan gambar: '.$e->getMessage()]);
            }
        }

        $produk->update($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->gambar && file_exists(public_path('uploads/' . $produk->gambar))) {
            @unlink(public_path('uploads/' . $produk->gambar));
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }

    public function exportPdf()
    {
        $produk = Produk::all();
        $pdf = Pdf::loadView('produk.pdf', compact('produk'));
        return $pdf->download('data_produk.pdf');
    }
}