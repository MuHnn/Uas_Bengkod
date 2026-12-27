<style>
    body { font-family: sans-serif; font-size: 11px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #333; padding: 5px; text-align: left; }
</style>
<h2>Data {{ ucfirst($jenis) }}</h2>
<table>
    <tr>@foreach ($kolom as $k)<th>{{ $k }}</th>@endforeach</tr>
    @foreach ($baris as $b)
        <tr>@foreach ($b as $nilai)<td>{{ $nilai }}</td>@endforeach</tr>
    @endforeach
</table>
