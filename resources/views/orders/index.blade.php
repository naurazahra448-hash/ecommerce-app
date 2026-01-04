@extends('layouts.app') {{-- Asumsikan Anda menggunakan layout aplikasi default Anda --}}

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Daftar Pesanan</h4>
                </div>
                <div class="card-body">
                    @if ($orders->isEmpty())
                        <div class="alert alert-info mb-0" role="alert">
                            Belum ada pesanan yang tersedia.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ID Pesanan</th>
                                        <th>Nama Pelanggan</th>
                                        <th>Status</th>
                                        <th>Tanggal Pesanan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td>{{ $order->id }}</td>
                                            {{-- Sesuaikan 'customer_name' dengan kolom yang ada di tabel pesanan Anda --}}
                                            <td>{{ $order->customer_name ?? 'N/A' }}</td>
                                            <td><span class="badge bg-{{ $order->status == 'Pending' ? 'warning' : ($order->status == 'Completed' ? 'success' : 'info') }}">{{ $order->status }}</span></td>
                                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                            <td>
                                                {{-- Menggunakan helper route() lebih disarankan jika rute Anda diberi nama --}}
                                                <a href="{{ url('/orders/' . $order->id) }}" class="btn btn-sm btn-primary">Lihat Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
