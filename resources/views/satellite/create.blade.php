@extends('layout.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Tambah Data Citra Satelit</div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('satellite.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <select name="locationId" class="form-select" required>
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->locationId }}">{{ $loc->city }} ({{ $loc->province }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Suhu Permukaan (°C)</label>
                            <input type="number" step="0.1" name="temperature_surface" class="form-control" placeholder="Contoh: 28.5" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Waktu Perekaman (Tanggal & Jam)</label>
                            <input type="datetime-local" name="recorded_at" class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('satellite.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
