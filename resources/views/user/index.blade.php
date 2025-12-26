@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Buku</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->stock }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
