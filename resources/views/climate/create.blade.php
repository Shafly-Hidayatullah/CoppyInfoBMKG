@extends('layout.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">Tambah Data Iklim</div>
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

                    <form action="{{ route('climate.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <select name="locationId" class="form-select" required>
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach($locations as $loc)
                                    {{-- PERBAIKAN: Pastikan menggunakan locationId --}}
                                    <option value="{{ $loc->locationId }}">{{ $loc->city }} - {{ $loc->province }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Curah Hujan (mm)</label>
                                <input type="number" step="0.01" name="rainfall_amount" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah Hari Hujan</label>
                                <input type="number" name="rainy_days" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Rekam</label>
                            <input type="date" name="record_date" class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('climate.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
