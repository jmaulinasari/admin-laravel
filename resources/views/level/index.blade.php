@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $tittle ?? '' }}</h5>
                <div class="mb-3" align="right">
                    <a href="{{ route('level.create') }}" class="btn btn-primary btn-sm">Create New Role</a>
                </div>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($levels as $level)
                        <tr>
                            <td>{{ ($loop->iteration) }}</td>
                            <td>{{ $level->name }}</td>
                            <td>
                                <a href="{{ route('level.edit', $level->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                <form method="post" id="delete-form{{ $level->id }}" class="d-inline" action="{{ route('level.destroy', $level->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm delete-btn">Delete</button>
                                </form>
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
