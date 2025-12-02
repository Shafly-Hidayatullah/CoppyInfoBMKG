@props(['show' => false])

@if($show)
    <div class="flex flex-row justify-between items-center gap-x-8">
        <!-- Button 1 -->
        <a onclick="window.location.href='{{ route('gempa-detail') }}'" class="flex bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-9 rounded-lg transition duration-200 flex items-center justify-center {{ request()->routeIs('gempa-detail') ? 'bg-green-500 hover:bg-green-700' : '' }}">
            <span>Terkini</span>
        </a>
        <!-- Button 2 -->
        <a onclick="window.location.href='{{ route('gempa-history') }}'" class="flex bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-9 rounded-lg transition duration-200 flex items-center justify-center {{ request()->routeIs('gempa-history') ? 'bg-green-500 hover:bg-green-700' : '' }}">
            <span>History</span>
        </a>
    </div>
@endif
