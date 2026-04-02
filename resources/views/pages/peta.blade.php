@extends('layouts.app', ['title' => 'Peta Interaktif'])

@section('content')
<div class="max-w-[1400px] mx-auto py-8 px-4 sm:px-6 lg:px-8">
    
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900">Laboratorium Geospasial</h1>
            <p class="text-gray-500 mt-1">Eksplorasi peta, analisis koordinat (DMS/DD), dan kalkulasi rute jalan.</p>
        </div>
        <div class="flex gap-2">
            <button onclick="useMyLocation()" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 shadow-sm rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Lokasi Saya
            </button>
            <button onclick="resetMap()" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 shadow-sm rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Reset Peta
            </button>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6">
        
        <div class="w-full lg:w-1/3 flex flex-col gap-6 order-2 lg:order-1">
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Pencarian Wilayah</label>
                <div class="flex gap-2">
                    <input type="text" id="searchInput" placeholder="Cari lokasi (cth: Monas, Jakarta)..." class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none text-sm" onkeypress="if(event.key === 'Enter') searchLocation()">
                    <button onclick="searchLocation()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 rounded-lg shadow-sm transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Layer Peta</label>
                <div class="grid grid-cols-3 gap-2">
                    <button onclick="changeBasemap('jalan', this)" class="basemap-btn ring-2 ring-blue-500 bg-blue-50 text-blue-700 py-2 rounded-lg text-xs font-bold transition-all">Jalan</button>
                    <button onclick="changeBasemap('satelit', this)" class="basemap-btn ring-0 bg-gray-50 text-gray-600 hover:bg-gray-100 py-2 rounded-lg text-xs font-bold transition-all">Satelit</button>
                    <button onclick="changeBasemap('topografi', this)" class="basemap-btn ring-0 bg-gray-50 text-gray-600 hover:bg-gray-100 py-2 rounded-lg text-xs font-bold transition-all">Topografi</button>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex-1">
                <div class="flex justify-between items-center mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Mode Analisis</label>
                    <button onclick="clearMap()" class="text-xs text-red-600 hover:text-red-800 hover:underline font-medium transition-colors">Reset Mode</button>
                </div>
                
                <div class="space-y-3 mb-6">
                    <button id="btn-koordinat" onclick="setMode('koordinat')" class="tool-btn w-full flex items-center p-3 border border-gray-200 rounded-xl hover:border-blue-400 hover:bg-blue-50 transition-all text-left group">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg mr-3 group-hover:bg-blue-200 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-gray-800">Cek Koordinat</span>
                            <span class="block text-xs text-gray-500">Lihat format Desimal & DMS</span>
                        </div>
                    </button>
                    <button id="btn-rute" onclick="setMode('rute')" class="tool-btn w-full flex items-center p-3 border border-gray-200 rounded-xl hover:border-green-400 hover:bg-green-50 transition-all text-left group">
                        <div class="bg-green-100 text-green-600 p-2 rounded-lg mr-3 group-hover:bg-green-200 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0121 18.382V7.618a1 1 0 01-.806-.984l-5.022-2.511a3 3 0 01-1.238-.641l0 0"/></svg>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-gray-800">Ukur Jarak & Rute</span>
                            <span class="block text-xs text-gray-500">Estimasi perjalanan via jalan raya</span>
                        </div>
                    </button>
                </div>

                <div id="outputContainer" class="hidden bg-slate-50 border border-slate-200 p-4 rounded-xl">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2" id="outputTitle">HASIL ANALISIS</p>
                    <div id="outputContent" class="text-sm text-gray-700"></div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-2/3 order-1 lg:order-2">
            <div class="bg-white p-1.5 rounded-2xl shadow-md border border-gray-200 h-[600px] lg:h-[700px] relative z-0">
                <div id="map" class="w-full h-full rounded-xl z-0 bg-slate-100"></div>
                
                <div id="loadingOverlay" class="absolute inset-0 bg-white/80 z-[1000] rounded-xl flex flex-col items-center justify-center hidden backdrop-blur-sm">
                    <svg class="animate-spin h-10 w-10 text-blue-600 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-sm font-semibold text-gray-600 animate-pulse">Memproses Data Geospasial...</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // --- KONFIGURASI AWAL ---
    const defaultCenter = [-2.5489, 118.0149]; // Titik Tengah Indonesia
    const defaultZoom = 5;
    
    const map = L.map('map', { zoomControl: false }).setView(defaultCenter, defaultZoom);
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    // Layer Groups
    const basemaps = {
        jalan: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }),
        satelit: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: '© Esri' }),
        topografi: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', { maxZoom: 17, attribution: '© OpenTopoMap' })
    };
    basemaps.jalan.addTo(map);

    let activeLayer = L.featureGroup().addTo(map);
    let currentMode = null;
    let routePoints = [];
    let routeLine = null;

    // --- UTILITIES: KONVERSI DESIMAL KE DMS (DERAJAT MENIT DETIK) ---
    // Ini sangat penting untuk edukasi geografi
    function toDMS(coordinate, type) {
        const absolute = Math.abs(coordinate);
        const degrees = Math.floor(absolute);
        const minutesNotTruncated = (absolute - degrees) * 60;
        const minutes = Math.floor(minutesNotTruncated);
        const seconds = ((minutesNotTruncated - minutes) * 60).toFixed(1);
        
        let direction = "";
        if (type === 'lat') direction = coordinate >= 0 ? "LU" : "LS";
        if (type === 'lng') direction = coordinate >= 0 ? "BT" : "BB";

        return `${degrees}° ${minutes}' ${seconds}" ${direction}`;
    }

    // --- FUNGSI INTERAKSI ---
    
    function showLoading(show) {
        const el = document.getElementById('loadingOverlay');
        show ? el.classList.remove('hidden') : el.classList.add('hidden');
    }

    function resetMap() {
        clearMap();
        map.flyTo(defaultCenter, defaultZoom, { duration: 1.5 });
    }

    function useMyLocation() {
        showLoading(true);
        map.locate({ setView: true, maxZoom: 15 });
    }

    // Event Listener bawaan Leaflet untuk lokasi
    map.on('locationfound', function(e) {
        showLoading(false);
        activeLayer.clearLayers();
        L.circleMarker(e.latlng, { radius: 8, color: '#2563eb', fillColor: '#3b82f6', fillOpacity: 1 })
            .addTo(activeLayer)
            .bindPopup("Lokasi Anda Saat Ini").openPopup();
        L.circle(e.latlng, { radius: e.accuracy, color: '#3b82f6', opacity: 0.2 }).addTo(activeLayer);
    });

    map.on('locationerror', function(e) {
        showLoading(false);
        alert("Gagal mendeteksi lokasi: " + e.message);
    });

    async function searchLocation() {
        const input = document.getElementById('searchInput').value;
        if (!input) return;
        
        showLoading(true);
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(input)}&countrycodes=id&limit=1`);
            const data = await res.json();
            
            if (data.length > 0) {
                map.flyTo([parseFloat(data[0].lat), parseFloat(data[0].lon)], 14, { duration: 1.5 });
            } else {
                alert('Lokasi tidak ditemukan.');
            }
        } catch (err) { alert('Terjadi kesalahan koneksi.'); }
        finally { showLoading(false); }
    }

    function changeBasemap(type, btnElement) {
        Object.values(basemaps).forEach(layer => map.removeLayer(layer));
        basemaps[type].addTo(map);

        // Reset semua style tombol
        document.querySelectorAll('.basemap-btn').forEach(btn => {
            btn.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50', 'text-blue-700');
            btn.classList.add('ring-0', 'bg-gray-50', 'text-gray-600');
        });
        // Aktifkan tombol yang dipilih
        btnElement.classList.remove('ring-0', 'bg-gray-50', 'text-gray-600');
        btnElement.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50', 'text-blue-700');
    }

    function setMode(mode) {
        currentMode = mode;
        clearMap(false); // false = jangan tutup panel
        document.getElementById('outputContainer').classList.remove('hidden');
        
        document.querySelectorAll('.tool-btn').forEach(btn => btn.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50'));
        document.getElementById('btn-' + mode).classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');

        const outTitle = document.getElementById('outputTitle');
        const outContent = document.getElementById('outputContent');
        
        if (mode === 'koordinat') {
            outTitle.innerText = "DATA KOORDINAT";
            outContent.innerHTML = "<p class='text-gray-500 italic'>Klik di mana saja pada peta untuk melihat data Lintang & Bujur.</p>";
            map.getContainer().style.cursor = 'crosshair';
        } else if (mode === 'rute') {
            outTitle.innerText = "KALKULASI RUTE";
            outContent.innerHTML = "<p class='text-gray-500 italic'>Klik peta untuk menentukan <b>Titik Awal (A)</b>.</p>";
            map.getContainer().style.cursor = 'pointer';
        }
    }

    // --- LOGIKA UTAMA SAAT KLIK PETA ---
    map.on('click', function(e) {
        if (!currentMode) return;
        
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        const outContent = document.getElementById('outputContent');

        if (currentMode === 'koordinat') {
            activeLayer.clearLayers();
            L.marker([lat, lng]).addTo(activeLayer).bindPopup("Titik Terpilih").openPopup();

            // Menampilkan format DD (Decimal) dan DMS (Degrees Minutes Seconds)
            outContent.innerHTML = `
                <div class="space-y-3">
                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <span class="text-xs text-blue-600 font-bold block">Format Desimal (DD)</span>
                        <div class="font-mono text-gray-800 font-semibold">${lat.toFixed(6)}, ${lng.toFixed(6)}</div>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg border border-orange-100">
                        <span class="text-xs text-orange-600 font-bold block">Format Geografis (DMS)</span>
                        <div class="font-mono text-gray-800 text-sm">
                            ${toDMS(lat, 'lat')}<br>
                            ${toDMS(lng, 'lng')}
                        </div>
                    </div>
                </div>
            `;
        } 
        else if (currentMode === 'rute') {
            // Reset jika sudah ada 2 titik dan user klik lagi (untuk rute baru)
            if (routePoints.length >= 2) {
                routePoints = [];
                activeLayer.clearLayers();
                if(routeLine) map.removeLayer(routeLine);
                outContent.innerHTML = "<p class='text-gray-500 italic'>Klik peta untuk menentukan <b>Titik Awal (A)</b>.</p>";
            }

            routePoints.push(e.latlng);

            // Membuat Marker A atau B
            const isStart = routePoints.length === 1;
            const color = isStart ? '#16a34a' : '#dc2626'; // Hijau / Merah
            const label = isStart ? 'A' : 'B';

            const markerIcon = L.divIcon({
                className: 'custom-pin',
                html: `<div style="background-color:${color}; width:24px; height:24px; border-radius:50%; border:3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:12px;">${label}</div>`,
                iconSize: [24, 24],
                iconAnchor: [12, 12]
            });

            const marker = L.marker(e.latlng, { icon: markerIcon, draggable: true }).addTo(activeLayer);
            
            // Simpan referensi marker agar bisa diupdate saat drag
            if(isStart) window.markerA = marker;
            else window.markerB = marker;

            // Event saat marker digeser
            marker.on('dragend', function(evt) {
                const newPos = evt.target.getLatLng();
                if(isStart) routePoints[0] = newPos;
                else routePoints[1] = newPos;
                calculateRoute(); // Hitung ulang rute
            });

            if (isStart) {
                outContent.innerHTML = `<p class="text-green-700 font-medium">Titik Awal (A) ditetapkan.</p><p class="text-gray-500 text-xs mt-1">Sekarang klik lokasi tujuan (Titik B).</p>`;
            } else {
                calculateRoute();
            }
        }
    });

    async function calculateRoute() {
        if (routePoints.length < 2) return;
        const outContent = document.getElementById('outputContent');
        const p1 = routePoints[0];
        const p2 = routePoints[1];

        outContent.innerHTML = `<span class="flex items-center text-blue-600 font-bold text-sm"><svg class="animate-spin h-4 w-4 mr-2" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menghitung jalur OSRM...</span>`;

        try {
            const url = `https://router.project-osrm.org/route/v1/driving/${p1.lng},${p1.lat};${p2.lng},${p2.lat}?overview=full&geometries=geojson`;
            const response = await fetch(url);
            const data = await response.json();

            if (data.code !== 'Ok') throw new Error("Rute tidak ditemukan");

            if(routeLine) activeLayer.removeLayer(routeLine);

            const route = data.routes[0];
            routeLine = L.geoJSON(route.geometry, {
                style: { color: '#3b82f6', weight: 6, opacity: 0.8 }
            }).addTo(activeLayer);

            // Fit Bounds agar rute terlihat semua
            map.fitBounds(routeLine.getBounds(), { padding: [50, 50] });

            const distKM = (route.distance / 1000).toFixed(2);
            const durationMins = Math.ceil(route.duration / 60);

            outContent.innerHTML = `
                <div class="bg-white rounded-lg border border-gray-200 p-3 shadow-sm">
                    <div class="flex justify-between items-end mb-2">
                        <span class="text-xs text-gray-500">Jarak Tempuh</span>
                        <span class="text-2xl font-black text-gray-800">${distKM} <span class="text-sm font-normal text-gray-500">km</span></span>
                    </div>
                    <div class="flex justify-between items-end border-t border-gray-100 pt-2">
                        <span class="text-xs text-gray-500">Waktu Berkendara</span>
                        <span class="text-base font-bold text-blue-600">~${durationMins} Menit</span>
                    </div>
                    <p class="text-[10px] text-gray-400 mt-2 text-center italic">Geser pin A/B untuk ubah rute</p>
                </div>
            `;
        } catch (e) {
            outContent.innerHTML = `<div class="p-2 bg-red-50 text-red-600 text-xs rounded border border-red-200">Gagal mengambil rute. Pastikan titik berada di area jalan raya.</div>`;
        }
    }

    function clearMap(hidePanel = true) {
        activeLayer.clearLayers();
        routePoints = [];
        routeLine = null;
        if (hidePanel) {
            currentMode = null;
            document.getElementById('outputContainer').classList.add('hidden');
            document.querySelectorAll('.tool-btn').forEach(btn => btn.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50'));
            map.getContainer().style.cursor = 'grab';
        } else {
            document.getElementById('outputContent').innerHTML = "<p class='text-gray-500 italic'>Peta dibersihkan. Lanjutkan mode aktif...</p>";
        }
    }
</script>
@endpush