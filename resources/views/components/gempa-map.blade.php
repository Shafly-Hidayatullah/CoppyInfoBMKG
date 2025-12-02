<div class="mt-6 p-4 border border-gray-300 rounded-lg shadow-lg bg-white m-2">
    <p class="font-bold text-xl">
        Gempa Bumi Terkini
    </p>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <div id="gempa-map" class="mt-2 w-full rounded-md" style="height: 225px;"></div>
    
    <div class="flex flex-row justify-between items-center mt-4 font-bold text-xs">
        <div class="flex flex-col justify-center items-center">
            <div class="flex flex-row items-center">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5.85417 16.6667C5.65972 16.6667 5.48973 16.6147 5.34417 16.5108C5.19861 16.4069 5.09778 16.2644 5.04167 16.0833L2.91667 9.16667H0.833336C0.597225 9.16667 0.399447 9.08667 0.240003 8.92667C0.0805585 8.76667 0.000558429 8.56889 2.87356e-06 8.33333C-0.000552682 8.09778 0.0794474 7.9 0.240003 7.74C0.400559 7.58 0.598336 7.5 0.833336 7.5H3.54167C3.72223 7.5 3.88556 7.55222 4.03167 7.65667C4.17778 7.76111 4.27834 7.90333 4.33334 8.08333L5.70834 12.5625L8.35417 0.666667C8.39584 0.472222 8.49306 0.3125 8.64584 0.1875C8.79861 0.0624999 8.97223 0 9.16667 0C9.36111 0 9.53473 0.0591667 9.6875 0.1775C9.84028 0.295833 9.9375 0.451945 9.97917 0.645833L11.7917 8.47917L12.9583 4.75C13.0139 4.56944 13.1144 4.42722 13.26 4.32333C13.4056 4.21944 13.5689 4.16722 13.75 4.16667C13.9311 4.16611 14.0908 4.21472 14.2292 4.3125C14.3675 4.41028 14.4717 4.54222 14.5417 4.70833L15.5833 7.5H15.8333C16.0694 7.5 16.2675 7.58 16.4275 7.74C16.5875 7.9 16.6672 8.09778 16.6667 8.33333C16.6661 8.56889 16.5861 8.76694 16.4267 8.9275C16.2672 9.08806 16.0694 9.16778 15.8333 9.16667H15C14.8194 9.16667 14.6597 9.11806 14.5208 9.02083C14.3819 8.92361 14.2778 8.79167 14.2083 8.625L13.8125 7.5625L12.4583 11.9167C12.4028 12.0972 12.2986 12.2431 12.1458 12.3542C11.9931 12.4653 11.8194 12.5139 11.625 12.5C11.4306 12.4861 11.2639 12.42 11.125 12.3017C10.9861 12.1833 10.8958 12.0342 10.8542 11.8542L9.16667 4.60417L6.64584 16.0208C6.60417 16.2153 6.51056 16.3681 6.365 16.4792C6.21945 16.5903 6.04917 16.6528 5.85417 16.6667Z" fill="#D70000"/>
                </svg>
                <span class="ml-1">{{ $earthquake->magnitude }}</span>
            </div>
            <span>Magnitudo</span>
        </div>
        <div class="flex flex-col justify-center items-center">
            <div class="flex flex-row items-center">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.2 0H0V18H18V0H16.8V6H14.4V8.4H13.2V12H10.8V14.4H9.6V13.2H8.4V9.6H6V6H3.6V4.8H1.2V0Z" fill="#D70000"/>
                </svg>
                <span class="ml-1">{{ $earthquake->depth }} km</span>
            </div>
            <span>Kedalaman</span>
        </div>
        <div class="flex flex-col justify-center items-center">
            <div class="flex flex-row items-center">
                <span class="ml-1">{{ $timestamp ? str_pad($timestamp->hour, 2, '0', STR_PAD_LEFT) : '00' }} : {{ $timestamp ? str_pad($timestamp->minute, 2, '0', STR_PAD_LEFT) : '00' }} WIB</span>
            </div>
            <span>Waktu</span>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const locationsData = @json($locations ?? []);

        let lat = -2.5489; // Default latitude (Indonesia center)
        let lon = 118.0149; // Default longitude (Indonesia center)

        if (locationsData && locationsData.length > 0) {
            lat = parseFloat(locationsData[0].latitude) || lat;
            lon = parseFloat(locationsData[0].longitude) || lon;
        }
        
        const map = L.map('gempa-map').setView([lat, lon], 10);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);
        
        L.marker([lat, lon]).addTo(map)
    });
</script>

