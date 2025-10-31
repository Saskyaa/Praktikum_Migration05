@extends('layout')

@section('title', 'Detail Pesanan')

@section('content')
<h2>Detail Pesanan</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>ID Pesanan</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($detail as $d)
        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->pesanan->id }}</td>
            <td>{{ $d->produk->nama }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
