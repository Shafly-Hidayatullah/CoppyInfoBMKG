    @extends('components.mobile')

    @section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <div class="relative w-full" style="height: calc(100vh - 180px);">
        <!-- Leaflet Map -->
        <div id="map" class="w-[358px] h-[520px] z-[1] fixed">
                <!-- Map Controls -->
            <div class="absolute top-5 right-5 z-[1000] flex flex-col gap-2.5">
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
        </div>
        
        <!-- Legend Panel -->
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 bg-white rounded-t-[20px] shadow-[1px_-2px_2px_0px_#555555] w-full max-w-[440px] z-[1000] transition-all duration-300 ease-in-out" id="legendPanel">
            <div class="p-5 overflow-y-auto h-full">
                <div id="legend-hari-tanpa-hujan" class="legend-content">
                    <div class="flex items-center gap-[15px] mb-[5px]">
                        <div class="bg-[#FF0000] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                        <p class="text-xs">Status Aktif</p>
                    </div>
                    <div class="flex items-center gap-[15px] mb-[5px]">
                        <div class="bg-[#FFA500] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                        <p class="text-xs">Status Waspada</p>
                    </div>
                    <div class="flex items-center gap-[15px] mb-[5px]">
                        <div class="bg-[#00FF00] h-[20px] w-[40px] rounded-[5px] flex-shrink-0"></div>
                        <p class="text-xs">Status Normal</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-volcano-marker {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 4px rgba(0,0,0,0.4);
        }
    </style>

    <script type="module">
        function getVolcanoColor(v) {
            // Example: You can customize the logic
            if (v.current_status === "Aktif") return "#FF0000";   // Red (danger)
            if (v.current_status === "Waspada") return "#FFA500"; // Orange
            if (v.current_status === "Normal") return "#00FF00"; // Yellow
            return "#00FF00"; // Green (normal)
        }

        // Default center Indonesia
        let lat = -2.5;
        let lon = 118.0;

        const locationsData = @json($locations ?? []);

        // Jika ada lokasi default dari backend
        if (locationsData && locationsData.length > 0) {
            lat = parseFloat(locationsData[0].latitude) || lat;
            lon = parseFloat(locationsData[0].longitude) || lon;
        }
                
        // FIX: Hapus baris map yang duplikat
        const map = L.map('map', {
            center: [lat, lon],
            zoom: 5,
            zoomControl: false,
            attributionControl: false
        });

        // Tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);

        // DOM controls
        const zoomInBtn = document.getElementById('zoomInBtn');
        const zoomOutBtn = document.getElementById('zoomOutBtn');
        const toggleLegendBtn = document.getElementById('toggleLegendBtn');
        const legendPanel = document.getElementById('legendPanel');
        const toggleIcon = document.getElementById('toggleIcon');

        // Zoom Buttons
        zoomInBtn.addEventListener('click', () => map.zoomIn());
        zoomOutBtn.addEventListener('click', () => map.zoomOut());

        // Legend Toggle
        let legendVisible = true;

        toggleLegendBtn.addEventListener('click', () => {
            legendVisible = !legendVisible;

            if (legendVisible) {
                legendPanel.classList.remove('hidden');
                toggleIcon.innerHTML = '<path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>';
            } else {
                legendPanel.classList.add('hidden');
                toggleIcon.innerHTML = '<path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"/>';
            }
        });

        // ================================
        // 🔥 AMBIL DATA GUNUNG DARI API
        // ================================
        fetch('/volcanoes')
            .then(res => res.json())
            .then(response => {
                const volcanoes = response.data;

                volcanoes.forEach(v => {
                    if (!v.location) return; // skip kalau tidak punya lokasi

                    const lat = v.location.latitude;
                    const lon = v.location.longitude;

                    const color = getVolcanoColor(v);

                    const volcanoIcon = L.divIcon({
                        className: "",
                        html: `<div class="custom-volcano-marker" style="background:${color}"></div>`,
                        iconSize: [30, 30],
                        iconAnchor: [15, 15]
                    });

                    L.marker([lat, lon], { icon: volcanoIcon })
                        .addTo(map)
                        .bindPopup(`
                            <b>${v.volcano_name}</b><br>
                            Status: ${v.current_status}<br>
                            Level: ${v.alert_level}<br>
                            Radius: ${v.radius} km
                        `);
                });
            })
            .catch(err => console.error("Error mengambil data volcano:", err));

    </script>


    @endsection