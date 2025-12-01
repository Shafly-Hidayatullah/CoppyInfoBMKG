@extends('layout.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">Edit Citra Satelit #{{ $satellite->imageryId }}</div>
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

                    <form action="{{ route('satellite.update', $satellite->imageryId) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <select name="locationId" class="form-select" required>
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->locationId }}"
                                        {{ $satellite->locationId == $loc->locationId ? 'selected' : '' }}>
                                        {{ $loc->city }} ({{ $loc->province }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Suhu Permukaan (°C)</label>
                            <input type="number" step="0.1" name="temperature_surface" value="{{ $satellite->temperature_surface }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Waktu Perekaman</label>
                            <input type="datetime-local" name="recorded_at"
                                   value="{{ \Carbon\Carbon::parse($satellite->recorded_at)->format('Y-m-d\TH:i') }}"
                                   class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('satellite.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
