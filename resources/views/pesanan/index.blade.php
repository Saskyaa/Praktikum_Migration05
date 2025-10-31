@extends('layout')

@section('title', 'Data Pesanan')

@section('content')
<h2>Data Pesanan</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Tanggal Pesanan</th>
            <th>Pelanggan</th>
            <th>Total Harga</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pesanan as $ps)
        <tr>
            <td>{{ $ps->id }}</td>
            <td>{{ $ps->tanggal_pesanan }}</td>
            <td>{{ $ps->pelanggan->nama }}</td>
            <td>Rp {{ number_format($ps->total_harga, 0, ',', '.') }}</td>
            <td>{{ ucfirst($ps->status) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
