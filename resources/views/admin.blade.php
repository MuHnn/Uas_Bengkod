@extends('layouts.app')
@section('content')
<h1>Data {{ ucfirst($jenis) }}</h1>
<a class="btn btn-success" href="{{ route('export', [$jenis, 'excel']) }}">Export Excel</a>
<a class="btn btn-danger" href="{{ route('export', [$jenis, 'pdf']) }}">Export PDF</a>
<table class="table">
    @foreach ($data as $d)
    <tr>
        @if ($jenis === 'obat')
            <td>{{ $d->nama_obat }}</td><td>{{ $d->kemasan }}</td><td>{{ $d->harga }}</td><td>Stok: {{ $d->stok }}</td>
        @else
            <td>{{ $d->nama }}</td><td>{{ $d->email }}</td><td>{{ $d->no_hp }}</td>
        @endif
    </tr>
    @endforeach
</table>
@endsection
