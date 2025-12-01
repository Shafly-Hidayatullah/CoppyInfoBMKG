@extends('layout.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">Edit Data Cuaca</div>
            <div class="card-body">
                <!-- Perhatikan route menggunakan weatherId -->
                <form action="{{ route('weather.update', $weather->weatherId) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label>Lokasi</label>
                        <select name="locationId" class="form-control" required>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->locationId }}" {{ $weather->locationId == $loc->locationId ? 'selected' : '' }}>
                                    {{ $loc->city }} ({{ $loc->province }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Suhu (°C)</label>
                            <input type="number" step="0.1" name="temperature" value="{{ $weather->temperature }}" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kelembaban (%)</label>
                            <input type="number" step="0.1" name="humidity" value="{{ $weather->humidity }}" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Angin (km/j)</label>
                            <input type="number" step="0.1" name="wind_speed" value="{{ $weather->wind_speed }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Kondisi Cuaca</label>
                        <select name="weather_condition" class="form-control" required>
                            @php $conditions = ['Cerah', 'Berawan', 'Hujan Ringan', 'Hujan Petir', 'Kabut']; @endphp
                            @foreach($conditions as $cond)
                                <option value="{{ $cond }}" {{ $weather->weather_condition == $cond ? 'selected' : '' }}>{{ $cond }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Tanggal Prakiraan</label>
                        <input type="date" name="forecast_date" value="{{ $weather->forecast_date }}" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('weather.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
