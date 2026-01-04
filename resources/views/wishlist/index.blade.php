@extends('layouts.app') {{-- Asumsikan Anda menggunakan layout aplikasi default Anda --}}

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Daftar Keinginan Anda (Wishlist)</h4>
                </div>
                <div class="card-body">
                    {{-- Menampilkan pesan success atau error dari controller --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    {{-- Menggunakan @empty() yang lebih aman daripada ->isEmpty() pada null --}}
                    @empty($wishlistItems)
                        <div class="alert alert-info mb-0" role="alert">
                            Wishlist Anda kosong.
                            <a href="{{ route('catalog.index') }}" class="btn btn-primary mt-2">Mulai Belanja</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Status Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($wishlistItems as $product)
                                        <tr>
                                            <td data-th="Product">
                                                <div class="row align-items-center">
                                                    <div class="col-sm-3 hidden-xs">
                                                        {{-- Gunakan accessor image_url dari Model Product Anda --}}
                                                        <img src="{{ $product->image_url ?? asset('images/no-image.png') }}" width="100" height="100" class="img-responsive""")/>>
                                                    </div>
                                                    <div class="col-sm-9">
                                                        <h4 class="nomargin">{{ $product->name }}</h4>
                                                        <p class="text-muted small">{{ Str::limit($product->description, 50) }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-th="Price">Rp {{ number_format($product->display_price ?? $product->price, 0, ',', '.') }}</td>
                                            <td data-th="Status Stok">
                                                @if($product->is_available ?? false)
                                                    <span class="badge bg-success">Tersedia ({{ $product->stock }} unit)</span>
                                                @else
                                                    <span class="badge bg-danger">Stok Habis / Tidak Aktif</span>
                                                @endif
                                            </td>
                                            <td class="actions" data-th="">
                                                {{-- Form untuk menghapus dari wishlist --}}
                                                <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="d-inline remove-from-wishlist-form">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm"> Hapus</button>
                                                </form>

                                                {{-- Tombol Tambah ke Keranjang (jika tersedia) --}}
                                                @if($product->is_available ?? false)
                                                <form action="{{ route('cart.add') }}" method="POST" class="d-inline add-to-cart-form">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn btn-primary btn-sm"> Ke Keranjang</button>
                                                </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="float-end mt-3">
                            <a href="{{ route('catalog.index') }}" class="btn btn-warning"> Lanjutkan Belanja</a>
                        </div>
                    @endempty
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
