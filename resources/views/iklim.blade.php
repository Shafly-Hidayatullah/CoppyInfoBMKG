@extends('components.mobile')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="relative w-full" style="height: calc(100vh - 180px);">
    <!-- Leaflet Map -->
    <div id="map" class="h-full w-full z-[1]"></div>
    
    <!-- Map Controls -->
    <div class="absolute top-5 right-5 z-[1000] flex flex-col gap-2.5">
        <button class="bg-[#3493ff] rounded-[25px] w-8 h-8 flex items-center justify-center shadow-[1px_2px_2px_0px_#555555] cursor-pointer border-none transition-transform hover:scale-105" id="menuBtn">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 fill-white">
                <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/>
            </svg>
        </button>
        <button class="bg-[#3493ff] rounded-[25px] w-8 h-8 flex items-center justify-center shadow-[1px_2px_2px_0px_#555555] cursor-pointer border-none transition-transform hover:scale-105" id="zoomInBtn">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 fill-white">
                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
            </svg>
        </button>
        <button class="bg-[#3493ff] rounded-[25px] w-8 h-8 flex items-center justify-center shadow-[1px_2px_2px_0px_#555555] cursor-pointer border-none transition-transform hover:scale-105" id="zoomOutBtn">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 fill-white">
                <path d="M19 13H5v-2h14v2z"/>
            </svg>
        </button>
        <button class="bg-[#3493ff] rounded-[25px] w-8 h-8 flex items-center justify-center shadow-[1px_2px_2px_0px_#555555] cursor-pointer border-none transition-transform hover:scale-105" id="toggleLegendBtn">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 fill-white" id="toggleIcon">
                <path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>
            </svg>
        </button>
    </div>
    
    <!-- Menu Dropdown -->
    <div class="absolute top-[20px] right-5 bg-white rounded-[12px] shadow-[1px_2px_4px_0px_#555555] p-2 hidden z-[1001]" id="menuDropdown">
        <div class="px-[8px] py-1.5 cursor-pointer whitespace-nowrap hover:bg-[#f0f0f0] menu-item text-xs" data-layer="hari-tanpa-hujan">Hari Tanpa Hujan</div>
        <div class="px-[8px] py-1.5 cursor-pointer whitespace-nowrap hover:bg-[#f0f0f0] menu-item text-xs" data-layer="analisis-curah-hujan">Analisis Curah Hujan Bulan Lalu</div>
        <div class="px-[8px] py-1.5 cursor-pointer whitespace-nowrap hover:bg-[#f0f0f0] menu-item text-xs" data-layer="prakiraan-curah-hujan">Prakiraan Curah Hujan Bulan Depan</div>
    </div>
    
    <!-- Legend Panel -->
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 bg-white rounded-t-[20px] shadow-[1px_-2px_2px_0px_#555555] w-full max-w-[440px] z-[1000] transition-all duration-300 ease-in-out" id="legendPanel">
        <div class="p-5 overflow-y-auto h-full">
            <div id="legend-hari-tanpa-hujan" class="legend-content">
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#369134] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">Sedang hujan</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#8bd48b] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">1 - 5 hari sejak terakhir hujan</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#e0fd67] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">6 - 10 hari sejak terakhir hujan</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#eae100] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">11 - 20 hari sejak terakhir hujan</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#efa800] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">21 - 30 hari sejak terakhir hujan</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#dc6200] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">31 - 60 hari sejak terakhir hujan</p>
                </div>
                <div class="flex items-center gap-[15px]">
                    <div class="bg-[#8e2800] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">> 60 hari sejak terakhir hujan</p>
                </div>
            </div>
            
            <div id="legend-analisis-curah-hujan" class="legend-content hidden">
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#340900] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">0 - 20 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#8e2800] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">21 - 50 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#dc6200] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">51 - 100 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#efa800] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">101 - 150 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#eae100] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">151 - 200 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#e0fd67] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">201 - 300 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#8bd48b] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">301 - 400 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#369134] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">401 - 500 mm</p>
                </div>
                <div class="flex items-center gap-[15px]">
                    <div class="bg-[#00450c] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">> 500 mm</p>
                </div>
            </div>
            
            <div id="legend-prakiraan-curah-hujan" class="legend-content hidden">
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#340900] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">0 - 20 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#8e2800] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">21 - 50 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#dc6200] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">51 - 100 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#efa800] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">101 - 150 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#eae100] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">151 - 200 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#e0fd67] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">201 - 300 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#8bd48b] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">301 - 400 mm</p>
                </div>
                <div class="flex items-center gap-[15px] mb-[5px]">
                    <div class="bg-[#369134] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">401 - 500 mm</p>
                </div>
                <div class="flex items-center gap-[15px]">
                    <div class="bg-[#00450c] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                    <p class="text-xs">> 500 mm</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module">
    // Initialize map centered on Indonesia
    const map = L.map('map', {
        center: [-2.5, 118.0],
        zoom: 5,
        zoomControl: false,
        attributionControl: false
    });

    // Add OpenStreetMap tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19
    }).addTo(map);

    // Current layer tracking
    let currentLayer = 'hari-tanpa-hujan';

    // Get DOM elements
    const menuBtn = document.getElementById('menuBtn');
    const menuDropdown = document.getElementById('menuDropdown');
    const zoomInBtn = document.getElementById('zoomInBtn');
    const zoomOutBtn = document.getElementById('zoomOutBtn');
    const toggleLegendBtn = document.getElementById('toggleLegendBtn');
    const legendPanel = document.getElementById('legendPanel');
    const toggleIcon = document.getElementById('toggleIcon');
    const menuItems = document.querySelectorAll('.menu-item');
    const legendContents = document.querySelectorAll('.legend-content');

    // Map controls - Menu toggle
    menuBtn.addEventListener('click', () => {
        menuDropdown.classList.toggle('hidden');
    });

    // Zoom controls
    zoomInBtn.addEventListener('click', () => {
        map.zoomIn();
    });

    zoomOutBtn.addEventListener('click', () => {
        map.zoomOut();
    });

    // Toggle legend panel
    toggleLegendBtn.addEventListener('click', () => {
        if (legendPanel.classList.contains('hidden')) {
            legendPanel.classList.remove('hidden');
            toggleIcon.innerHTML = '<path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>';
        } else {
            legendPanel.classList.add('hidden');
            toggleIcon.innerHTML = '<path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"/>';
        }
    });

    // Menu item selection
    menuItems.forEach(item => {
        item.addEventListener('click', function() {
            // Update active menu item
            menuItems.forEach(i => {
                i.classList.remove('bg-[#3493ff]', 'text-white');
                i.classList.add('hover:bg-[#f0f0f0]');
            });
            this.classList.add('bg-[#3493ff]', 'text-white');
            this.classList.remove('hover:bg-[#f0f0f0]');
            
            // Update current layer
            currentLayer = this.getAttribute('data-layer');
            
            // Hide all legends
            legendContents.forEach(l => l.classList.add('hidden'));
            
            // Show selected legend
            const selectedLegend = document.getElementById('legend-' + currentLayer);
            if (selectedLegend) {
                selectedLegend.classList.remove('hidden');
            }
            
            // Close dropdown
            menuDropdown.classList.add('hidden');
            
            // Log layer change (you can add API calls here to fetch different data)
            console.log('Layer changed to:', currentLayer);
        });
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (event) => {
        if (!menuDropdown.contains(event.target) && !menuBtn.contains(event.target)) {
            menuDropdown.classList.add('hidden');
        }
    });

    // Add sample marker for demonstration
    L.marker([-6.2, 106.8]).addTo(map)
        .bindPopup('<b>Jakarta</b><br>Example location');
</script>
@endsection