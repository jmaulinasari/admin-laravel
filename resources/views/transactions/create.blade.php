@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Tambah Transaksi</h5>
                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="customer_id" class="form-label">Customer</label>
                        <select class="form-control" id="customer_id" name="customer_id" required>
                            <option value="">Pilih Customer</option>
                            @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="service_id" class="form-label">Layanan</label>
                        <select class="form-control" id="service_id" name="service_id" required>
                            <option value="">Pilih Layanan</option>
                            @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }} - Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}/kg</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="weight" class="form-label">Berat (Kg)</label>
                        <input type="number" class="form-control" id="weight" name="weight" step="0.1" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
