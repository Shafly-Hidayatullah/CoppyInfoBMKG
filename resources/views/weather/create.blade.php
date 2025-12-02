@extends('layout.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Tambah Data Cuaca</div>
            <div class="card-body">
                <form action="{{ route('weather.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Lokasi</label>
                        <select name="locationId" class="form-control" required>
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->locationId }}">{{ $loc->city }} ({{ $loc->province }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Suhu (°C)</label>
                            <input type="number" step="0.1" name="temperature" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kelembaban (%)</label>
                            <input type="number" step="0.1" name="humidity" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kecepatan Angin (km/j)</label>
                            <input type="number" step="0.1" name="wind_speed" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Kondisi Cuaca</label>
                        <select name="weather_condition" class="form-control" required>
                            <option value="Cerah">Cerah</option>
                            <option value="Berawan">Berawan</option>
                            <option value="Hujan Ringan">Hujan Ringan</option>
                            <option value="Hujan Petir">Hujan Petir</option>
                            <option value="Kabut">Kabut</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Tanggal Prakiraan</label>
                        <input type="date" name="forecast_date" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('weather.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
