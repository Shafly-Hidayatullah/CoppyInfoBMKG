@extends('layout.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Data Citra Satelit</h2>
        <a href="{{ route('satellite.create') }}" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('satellite.filter') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-auto">
                    <label class="col-form-label fw-bold">Tampilkan Data Terakhir:</label>
                </div>
                <div class="col-auto">
                    <select name="hours" class="form-select">
                        <option value="3" {{ request('hours') == 3 ? 'selected' : '' }}>3 Jam Terakhir</option>
                        <option value="6" {{ request('hours') == 6 ? 'selected' : '' }}>6 Jam Terakhir</option>
                        <option value="12" {{ request('hours') == 12 ? 'selected' : '' }}>12 Jam Terakhir</option>
                        <option value="24" {{ request('hours') == 24 ? 'selected' : '' }}>24 Jam Terakhir</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-secondary">Filter</button>
                    <a href="{{ route('satellite.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Lokasi</th>
                        <th>Suhu Permukaan</th>
                        <th>Waktu Perekaman</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($imageries as $satellite)
                    <tr>
                        <td>{{ $satellite->imageryId }}</td>
                        <td>
                            {{ optional($satellite->location)->city ?? 'Lokasi Dihapus' }}
                            <small class="text-muted d-block">{{ optional($satellite->location)->province }}</small>
                        </td>
                        <td>
                            {{ $satellite->temperature_surface }}°C
                            @if($satellite->temperature_surface > 30)
                                <span class="badge bg-danger">Panas</span>
                            @elseif($satellite->temperature_surface < 20)
                                <span class="badge bg-info">Dingin</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($satellite->recorded_at)->translatedFormat('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('satellite.edit', $satellite->imageryId) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('satellite.destroy', $satellite->imageryId) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus citra satelit ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data citra satelit.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if(method_exists($imageries, 'links'))
                <div class="mt-3">
                    {{ $imageries->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
