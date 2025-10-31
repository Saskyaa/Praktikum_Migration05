@extends('layout')

@section('title', 'Data Produk')

@section('content')
<h2>Data Produk</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Deskripsi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($produk as $pr)
        <tr>
            <td>{{ $pr->id }}</td>
            <td>{{ $pr->nama }}</td>
            <td>Rp {{ number_format($pr->harga, 0, ',', '.') }}</td>
            <td>{{ $pr->stok }}</td>
            <td>{{ $pr->deskripsi }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
