@props([
    'id' => null,
    'magnitude' => '4.8',
    'district' => 'Karera',
    'city' => 'Sumba Timur',
    'datetime' => '13 Juni 2025 09:28:06 WIB',
    'distance' => '826 km dari Semolowaru',
])

@php
    $href = $id ? route('gempa-detail', $id) : '#';
@endphp

<a href="{{ $href }}" class="block">
    <div class="flex items-center bg-white rounded-xl border-2 border-gray-200 shadow-sm p-4 mb-4">
        <div class="flex-shrink-0 w-16 h-16 rounded-full flex items-center justify-center bg-gray-50 border-2 border-gray-200">
            <span class="text-xl font-bold text-orange-500">{{ $magnitude }}</span>
        </div>
        <div class="flex-1 ml-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold text-sm text-gray-800">{{ $district }}, {{ $city }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $datetime }}</p>
                </div>
                <div class="text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-2">{{ $distance }}</p>
        </div>
    </div>
</a>