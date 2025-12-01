import './bootstrap';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import iconUrl from 'leaflet/dist/images/marker-icon.png';
import iconRetinaUrl from 'leaflet/dist/images/marker-icon-2x.png';
import shadowUrl from 'leaflet/dist/images/marker-shadow.png';

// Fix Leaflet's default icon paths when bundling with Vite
L.Icon.Default.mergeOptions({
    iconUrl,
    iconRetinaUrl,
    shadowUrl,
});

document.addEventListener("DOMContentLoaded", () => {
    console.log('[app.js] DOMContentLoaded — script loaded');
    // Dropdown toggle (existing behavior)
    const btn = document.getElementById("dropdownButton");
    const menu = document.getElementById("dropdownMenu");

    if (btn && menu) {
        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    }

    // Gempa map initialization
    try {
        const mapEl = document.getElementById('gempaMap');
        console.log('[app.js] gempa map element:', mapEl);
        if (!mapEl) {
            console.log('[app.js] gempaMap element not found — skipping map init');
        }
        if (mapEl && !window._gempaMapInitialized) {
            console.log('[app.js] initializing gempa map');
            window._gempaMapInitialized = true;

            const center = [-6.200000, 106.816666];
            const map = L.map('gempaMap').setView(center, 5);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Add markers from data-earthquakes (JSON)
            const raw = mapEl.dataset.earthquakes || '[]';
            let earthquakes = [];
            try {
                earthquakes = JSON.parse(raw);
            } catch (e) {
                console.warn('Invalid earthquakes data', e);
            }

            if (Array.isArray(earthquakes) && earthquakes.length > 0) {
                earthquakes.forEach(eq => {
                    const lat = parseFloat(eq.lat || eq.latitude || eq.latlng?.[0]);
                    const lon = parseFloat(eq.lon || eq.longitude || eq.latlng?.[1]);
                    if (!isNaN(lat) && !isNaN(lon)) {
                        const place = eq.place || eq.title || 'Lokasi';
                        const mag = eq.magnitude || eq.m;
                        L.marker([lat, lon]).addTo(map)
                            .bindPopup(`${place}<br/>M: ${mag ?? '-'}`);
                    }
                });
            } else {
                L.marker(center).addTo(map).bindPopup('Contoh: Jakarta').openPopup();
            }

            // Simple locate control
            const locateBtn = L.control({ position: 'topright' });
            locateBtn.onAdd = function () {
                const el = L.DomUtil.create('button', 'bg-white p-2 rounded shadow');
                el.style.cursor = 'pointer';
                el.innerHTML = '📍';
                el.title = 'Tentukan lokasi saya';
                L.DomEvent.on(el, 'click', function (e) {
                    e.preventDefault();
                    map.locate({ setView: true, maxZoom: 12 });
                });
                return el;
            };
            locateBtn.addTo(map);

            map.on('locationfound', function (e) {
                L.marker(e.latlng).addTo(map).bindPopup('Anda di sini').openPopup();
            });
            map.on('locationerror', function (e) {
                console.warn('Lokasi gagal: ', e.message);
            });

            // Refresh button
            const refresh = document.getElementById('gempaRefresh');
            if (refresh) {
                refresh.addEventListener('click', function () {
                    map.setView(center, 5);
                });
            }
        }
    } catch (err) {
        console.error('Gempa map init error', err);
    }
});
