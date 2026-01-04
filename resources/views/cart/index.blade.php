@extends('layouts.app') {{-- Asumsikan Anda menggunakan layout aplikasi default Anda --}}

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Keranjang Belanja Anda</h4>
                </div>
                <div class="card-body">
                    {{-- Menampilkan pesan success atau error dari controller --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @php $total = 0; @endphp

                    @if(session('cart') && count(session('cart')) > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Kuantitas</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(session('cart') as $id => $details)
                                        @php $total += $details['price'] * $details['quantity']; @endphp
                                        <tr data-id="{{ $id }}">
                                            <td data-th="Product">
                                                <div class="row align-items-center">
                                                    <div class="col-sm-3 hidden-xs">
                                                        <img src="{{ $details }}" width="100" height="100" class="img-responsive""")/>>
                                                    </div>
                                                    <div class="col-sm-9">
                                                        <h4 class="nomargin">{{ $details['name'] }}</h4>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-th="Price">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                            <td data-th="Quantity">
                                                {{-- Form untuk update kuantitas --}}
                                                <form action="{{ route('cart.update', $id) }}" method="POST" class="form-inline update-cart-form">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="quantity" value="{{ $details['quantity'] }}" class="form-control quantity-input" min="1" style="width: 70px;""")/>>
                                                </form>
                                            </td>
                                            <td data-th="Subtotal" class="text-center">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                                            <td class="actions" data-th="">
                                                {{-- Form untuk menghapus item --}}
                                                <form action="{{ route('cart.remove', $id) }}" method="POST" class="remove-from-cart-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i> Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="float-end">
                            <h4><strong>Total: Rp {{ number_format($total, 0, ',', '.') }}</strong></h4>
                            <a href="{{ route('catalog.index') }}" class="btn btn-warning mt-2"><i class="fa fa-angle-left"></i> Lanjutkan Belanja</a>
                            <a href="{{ route('checkout.index') }}" class="btn btn-success mt-2">Checkout <i class="fa fa-angle-right"></i></a>
                        </div>
                    @else
                        <div class="alert alert-info mb-0" role="alert">
                            Keranjang belanja Anda kosong.
                            <a href="{{ route('catalog.index') }}" class="btn btn-primary mt-2">Mulai Belanja</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Sedikit JS untuk auto-submit form update saat kuantitas berubah --}}
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        const quantityInputs = document.querySelectorAll('.quantity-input');
        quantityInputs.forEach(input => {
            input.addEventListener('change', function () {
                this.closest('form').submit();
            });
        });
    });
</script>
@endsection
