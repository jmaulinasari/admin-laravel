@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Laporan Penjualan</h5>
                <h6>Total Penjualan: Rp {{ number_format($totalSales, 0, ',', '.') }}</h6>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Layanan</th>
                            <th>Berat (Kg)</th>
                            <th>Subtotal</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->id }}</td>
                            <td>{{ $transaction->customer->name }}</td>
                            <td>{{ $transaction->service->name }}</td>
                            <td>{{ $transaction->weight }}</td>
                            <td>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
                            <td>{{ $transaction->status == 0 ? 'Baru' : 'Sudah Diambil' }}</td>
                            <td>{{ $transaction->created_at->format('d-m-Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection