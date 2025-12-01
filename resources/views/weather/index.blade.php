@extends('layout.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Cuaca</h2>
    <a href="{{ route('weather.create') }}" class="btn btn-primary">+ Tambah Data</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Lokasi</th>
                    <th>Suhu</th>
                    <th>Kelembaban</th>
                    <th>Angin</th>
                    <th>Kondisi</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($weathers as $weather)
                <tr>
                    <td>{{ $weather->weatherId }}</td>
                    <td>
                        {{ $weather->location->city ?? 'Lokasi Dihapus' }}
                        <br><small class="text-muted">{{ $weather->location->province ?? '' }}</small>
                    </td>
                    <td>{{ $weather->temperature }}°C</td>
                    <td>{{ $weather->humidity }}%</td>
                    <td>{{ $weather->wind_speed }} km/j</td>
                    <td>
                        <span class="badge bg-info text-dark">{{ $weather->weather_condition }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($weather->forecast_date)->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('weather.edit', $weather->weatherId) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('weather.destroy', $weather->weatherId) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center">Belum ada data cuaca.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $weathers->links() }}
    </div>
</div>
@endsection
