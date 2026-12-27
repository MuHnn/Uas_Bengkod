@extends('layouts.app')
@section('content')
<h1>Login</h1>
<form method="POST" action="/login">
    @csrf
    <input class="form-control mb-2" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    @error('email') <p class="text-danger">{{ $message }}</p> @enderror
    <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-primary">Masuk</button>
</form>
@endsection
