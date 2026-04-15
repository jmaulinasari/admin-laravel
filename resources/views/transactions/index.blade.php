@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Daftar Transaksi</h5>
                <a href="{{ route('transactions.create') }}" class="btn btn-primary mb-3">Tambah Transaksi</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Layanan</th>
                            <th>Berat (Kg)</th>
                            <th>Subtotal</th>
                            <th>Status</th>
                            <th>Aksi</th>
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
                            <td>
                                @if($transaction->status == 0)
                                <form action="{{ route('transactions.updateStatus', $transaction->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Update Status</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection