<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use Illuminate\Support\Facades\Redirect;

class WishlistController extends Controller
{
    /**
     * Menampilkan daftar produk di wishlist pengguna yang sedang login.
     * Rute: GET /wishlist
     * Nama Rute: wishlist.index
     */
    public function index()
    {
        // Mengambil user yang sedang login
        $user = Auth::user();

        // Memuat produk yang ada di wishlist melalui relasi
        $wishlistItems = $user->wishlist;

        return view('wishlist.index', compact('wishlistItems'));
    }

    /**
     * Menambahkan atau menghapus (toggle) produk dari wishlist.
     * Rute: POST /wishlist/toggle/{product}
     * Nama Rute: wishlist.toggle
     */
    public function toggle(Product $product)
    {
        $user = Auth::user();

        // Method attach/detach akan otomatis menangani penambahan atau penghapusan
        $user->wishlist()->toggle($product->id);

        $isAdded = $user->wishlist()->where('product_id', $product->id)->exists();

        if ($isAdded) {
            return Redirect::back()->with('success', 'Produk berhasil ditambahkan ke wishlist.');
        } else {
            return Redirect::back()->with('success', 'Produk berhasil dihapus dari wishlist.');
        }
    }
}

