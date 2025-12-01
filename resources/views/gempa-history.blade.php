@extends('components.mobile', [
    'showActions' => true    
])

@section('content')
    <div class="container mt-4">

        @foreach($earthquakes as $earthquake)

            @php
                $timestamp = $earthquake->timestamp;

                $formattedTime = 
                    str_pad($timestamp->day ?? 0, 2, '0', STR_PAD_LEFT) . '/' .
                    str_pad($timestamp->month ?? 0, 2, '0', STR_PAD_LEFT) . '/' .
                    str_pad($timestamp->year ?? 0, 4, '0', STR_PAD_LEFT) . ' ' .
                    str_pad($timestamp->hour ?? 0, 2, '0', STR_PAD_LEFT) . ':' .
                    str_pad($timestamp->minute ?? 0, 2, '0', STR_PAD_LEFT) . ' WIB';
            @endphp

            <a href="{{ route('gempa-detail', ['id' => $earthquake->earthquakeId]) }}">
                @include('components.gempa-history-card', [
                    'id' => $earthquake->earthquakeId,
                    'magnitude' => $earthquake->magnitude,
                    'district' => $earthquake->location->district ?? 'Tidak diketahui',
                    'city' => $earthquake->location->city ?? 'Tidak diketahui',
                    'datetime' => $earthquake->formatted_date . ' ' . $formattedTime,
                    'distance' => $earthquake->distance_km . 'km' ?? '-',
                ])
            </a>

        @endforeach

    </div>
@endsection
