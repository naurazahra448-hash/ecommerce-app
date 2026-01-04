<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // Pastikan Anda memiliki model Order
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    /**
     * Tampilkan daftar pesanan (orders).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil semua pesanan dari database
        $orders = Order::all();

        // Kirim data pesanan ke view 'orders.index'
        return view('orders.index', compact('orders'));
    }

    /**
     * Tampilkan detail pesanan tertentu.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Cari pesanan berdasarkan ID, jika tidak ditemukan akan menampilkan 404
        $order = Order::findOrFail($id);

        // Kirim data pesanan ke view 'orders.show'
        return view('orders.show', compact('order'));
    }

    // Anda dapat menambahkan metode lain seperti create, store, edit, update, destroy sesuai kebutuhan
}
