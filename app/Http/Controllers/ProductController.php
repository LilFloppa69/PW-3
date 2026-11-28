<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Menampilkan semua produk
    public function semuanya()
    {
        $products = Product::all();

        return view('product.all', [
            'title' => 'Semua Produk',
            'data' => $products
        ]);
    }

    // Menampilkan form tambah
    public function tambah()
    {
        return view('product.create', [
            'title' => 'Tambah Data Produk'
        ]);
    }

    // Menyimpan produk baru (Mass Assignment)
    public function simpan(Request $request)
    {
        // Simpan file foto jika ada
        $file_foto = $request->hasFile('file_foto')
            ? Storage::disk('public')->putFile(
                'produk',
                $request->file('file_foto')
            )
            : null;

        // Mass Assignment
        Product::query()->create([
            'file_foto' => $file_foto,
            'nama'      => $request->nama,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
            'tersedia'  => $request->tersedia,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/produk/semuanya');
    }

    // Menampilkan form ubah
    public function ubah(Product $product)
    {
        return view('product.edit', [
            'produk' => $product
        ]);
    }

    // Menyimpan perubahan produk
    public function update(Request $request, Product $product)
    {
        $product->nama = $request->nama;
        $product->harga = $request->harga;
        $product->stok = $request->stok;
        $product->tersedia = $request->tersedia;
        $product->deskripsi = $request->deskripsi;

        // Ganti foto hanya jika ada foto baru
        if ($request->hasFile('file_foto')) {
            $product->file_foto = Storage::disk('public')->putFile(
                'produk',
                $request->file('file_foto')
            );
        }

        $product->save();

        return redirect('/produk/semuanya');
    }
}
