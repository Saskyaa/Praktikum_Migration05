@extends('layout')

@section('title', 'Data Pelanggan')

@section('content')
<h2>Data Pelanggan</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>No Telepon</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pelanggan as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->alamat }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->no_telepon }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
