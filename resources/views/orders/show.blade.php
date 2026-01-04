@extends('layouts.app') {{-- Asumsikan Anda menggunakan layout aplikasi default Anda --}}

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Detail Pesanan #{{ $order->id }}</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>ID Pesanan:</strong></label>
                        <p class="form-control-static">{{ $order->id }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Nama Pelanggan:</strong></label>
                        {{-- Sesuaikan 'customer_name' dengan kolom yang ada di tabel pesanan Anda --}}
                        <p class="form-control-static">{{ $order->customer_name ?? 'N/A' }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Status:</strong></label>
                        <p class="form-control-static">
                            <span class="badge bg-{{ $order->status == 'Pending' ? 'warning' : ($order->status == 'Completed' ? 'success' : 'info') }}">
                                {{ $order->status }}
                            </span>
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Alamat Pengiriman:</strong></label>
                         {{-- Sesuaikan 'shipping_address' dengan kolom yang ada di tabel pesanan Anda --}}
                        <p class="form-control-static">{{ $order->shipping_address ?? 'Tidak tersedia' }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><strong>Tanggal Pesanan:</strong></label>
                        <p class="form-control-static">{{ $order->created_at->format('d F Y H:i') }}</p>
                    </div>

                    {{-- Tambahkan detail item pesanan di sini jika diperlukan --}}

                    <a href="{{ url('/orders') }}" class="btn btn-secondary">Kembali ke Daftar Pesanan</a>
                    {{-- Atau menggunakan helper route() jika Anda menamainya: route('orders.index') --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
