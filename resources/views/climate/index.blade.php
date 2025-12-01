@extends('layout.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard Data Iklim</h2>
        <a href="{{ route('climate.create') }}" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <!-- Form Filter Tanggal (Memanfaatkan method filterByDate Anda) -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ url('climate/filter') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-auto">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-auto">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-secondary">Filter</button>
                    <a href="{{ route('climate.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Lokasi</th>
                        <th>Curah Hujan</th>
                        <th>Hari Hujan</th>
                        <th>Tanggal Rekam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($climates as $climate)
                    <tr>
                        <td>{{ $climate->climateId }}</td>
                        <td>
                            <!-- Menggunakan optional() agar tidak error jika lokasi terhapus -->
                            {{ optional($climate->location)->city ?? 'Lokasi Tidak Ditemukan' }}
                            <small class="text-muted d-block">{{ optional($climate->location)->province }}</small>
                        </td>
                        <td>{{ $climate->rainfall_amount }} mm</td>
                        <td>{{ $climate->rainy_days }} hari</td>
                        <td>{{ \Carbon\Carbon::parse($climate->record_date)->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('climate.edit', $climate->climateId) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('climate.destroy', $climate->climateId) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data iklim.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination (Jika pakai paginate di controller) -->
            @if(method_exists($climates, 'links'))
                <div class="mt-3">
                    {{ $climates->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
