<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Menggunakan model Product yang Anda berikan
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class CartController extends Controller
{
    /**
     * Menampilkan isi keranjang belanja.
     * Rute: GET /cart
     * Nama Rute: cart.index
     */
    public function index()
    {
        $cart = Session::get('cart', []);

        return view('cart.index', compact('cart'));
    }

    /**
     * Menambahkan produk ke keranjang belanja.
     * Rute: POST /cart/add
     * Nama Rute: cart.add
     */
    public function add(Request $request)
    {
        $productId = $request->product_id;
        // Memastikan kuantitas adalah integer positif
        $quantity = max(1, (int) $request->quantity ?? 1);

        // Menggunakan findOrFail untuk menangani jika produk tidak ditemukan (404)
        $product = Product::findOrFail($productId);
        $cart = Session::get('cart', []);

        // Cek stok sebelum menambahkan ke keranjang
        if (!$product->is_available || $product->stock < $quantity) {
            return Redirect::back()->with('error', 'Stok produk tidak mencukupi atau tidak tersedia.');
        }

        if (isset($cart[$productId])) {
            // Jika produk sudah ada, perbarui kuantitas
            $newQuantity = $cart[$productId]['quantity'] + $quantity;
            if ($product->stock < $newQuantity) {
                 return Redirect::back()->with('error', 'Menambahkan jumlah tersebut melebihi stok yang tersedia.');
            }
            $cart[$productId]['quantity'] = $newQuantity;
        } else {
            // JIKA BELUM ADA DI KERANJANG: Inisialisasi item keranjang baru dengan detail lengkap
           
        }

        // Simpan keranjang yang sudah diperbarui kembali ke session
        Session::put('cart', $cart);

        return Redirect::back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Memperbarui kuantitas item di keranjang.
     * Rute: PATCH /cart/{item} (atau /cart/{productId})
     * Nama Rute: cart.update
     */
    public function update(Request $request, $productId)
    {
        $quantity = (int) $request->quantity;

        if ($quantity <= 0) {
            return $this->remove($productId);
        }

        $cart = Session::get('cart');
        if(isset($cart[$productId])) {
            $product = Product::findOrFail($productId);
            if ($product->stock < $quantity) {
                return Redirect::back()->with('error', 'Jumlah yang diminta melebihi stok yang tersedia.');
            }
            $cart[$productId]['quantity'] = $quantity;
            Session::put('cart', $cart);
            return Redirect::back()->with('success', 'Keranjang berhasil diperbarui.');
        }
        return Redirect::back()->with('error', 'Item keranjang tidak ditemukan.');
    }

    /**
     * Menghapus item dari keranjang belanja.
     * Rute: DELETE /cart/{item} (atau /cart/{productId})
     * Nama Rute: cart.remove
     */
    public function remove($productId)
    {
        $cart = Session::get('cart');
        if(isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put('cart', $cart);
        }
        return Redirect::back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
