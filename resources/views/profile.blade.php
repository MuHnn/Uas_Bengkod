@extends('layouts.app')
@section('content')
<h1>Profile</h1>
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('password.ganti') }}">
    @csrf
    @method('PUT')

    @foreach ([
        'password_lama' => 'Password Lama',
        'password' => 'Password Baru',
        'password_confirmation' => 'Konfirmasi Password Baru',
    ] as $nama => $label)
        <label for="{{ $nama }}">{{ $label }}</label>
        <input type="password" name="{{ $nama }}" id="{{ $nama }}" required>
        @error($nama)
            <small style="color:red">{{ $message }}</small>
        @enderror
        <br>
    @endforeach

    <button type="submit">Simpan</button>
</form>
@endsection
