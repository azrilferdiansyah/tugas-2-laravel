@extends('layouts.app')

@section('title', 'Daftar Penulis')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-4 fw-bold">✍️ Daftar Penulis</h3>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Negara</th>
                        <th>Total Buku</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($authors as $author)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $author->name }}</td>
                            <td>{{ $author->country }}</td>
                            <td>
                                <span class="badge bg-dark">{{ $author->books_count }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
