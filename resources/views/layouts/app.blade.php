<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Poliklinik</title>
<style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: "Segoe UI", Arial, sans-serif; background: #f1f5f9; color: #1e293b; }
    nav { display: flex; align-items: center; gap: 24px; padding: 14px 32px; background: #0f766e; }
    nav strong, nav a { color: #fff; text-decoration: none; }
    nav a:hover { text-decoration: underline; }
    nav form { margin: 0 0 0 auto; padding: 0; background: none; box-shadow: none; }
    main { max-width: 1000px; margin: 32px auto; padding: 0 20px; }
    h1 { margin-top: 0; }
    form { max-width: 440px; padding: 24px; background: #fff; border-radius: 10px; box-shadow: 0 2px 8px #0001; }
    label { display: block; margin-bottom: 6px; font-weight: 600; }
    input { width: 100%; padding: 10px; margin-bottom: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font: inherit; }
    small { display: block; margin: -6px 0 8px; }
    button, .btn { display: inline-block; padding: 9px 18px; border: 0; border-radius: 6px; background: #0f766e; color: #fff; font: inherit; text-decoration: none; cursor: pointer; }
    nav button { background: #fff; color: #0f766e; }
    .btn-success { background: #15803d; }
    .btn-danger { background: #b91c1c; }
    table { width: 100%; margin: 16px 0; border-collapse: collapse; background: #fff; box-shadow: 0 2px 8px #0001; }
    th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
    th { background: #e2e8f0; }
    .alert-success { max-width: 440px; padding: 12px; margin-bottom: 16px; border-radius: 6px; background: #dcfce7; color: #166534; }
    .text-danger { color: #b91c1c; }
</style>
</head>
<body>
@auth
<nav>
    <strong>Poliklinik</strong>
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('profile') }}">Profile</a>
    @if (auth()->user()->role === 'admin')
        @foreach (['dokter', 'pasien', 'obat'] as $j)
            <a href="{{ route('admin', $j) }}">Data {{ ucfirst($j) }}</a>
        @endforeach
    @elseif (auth()->user()->role === 'pasien')
        <a href="{{ route('riwayat.index') }}">Riwayat</a>
    @endif
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button>Logout</button>
    </form>
</nav>
@endauth
<main>
    @yield('content')
</main>
</body>
</html>
