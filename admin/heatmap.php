<?php include '../includes/header.php'; ?>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- Leaflet.heat -->
<script src="https://unpkg.com/leaflet.heat/dist/leaflet-heat.js"></script>

<div class="mb-8">
    <h1 class="text-3xl cyber-font text-white mb-2">THREAT <span class="neon-text-blue">HEATMAP</span></h1>
    <p class="text-slate-400 text-sm">Geospatial analysis of cybercrime density across Nepal</p>
</div>

<div class="grid lg:grid-cols-4 gap-6 h-[70vh]">
    <div class="lg:col-span-1 space-y-6">
        <div class="glass-panel p-6">
            <h3 class="cyber-font text-cyan-400 mb-4 text-sm tracking-wider uppercase">Regional Data</h3>
            
            <div class="space-y-4">
                <div class="border-b border-slate-700 pb-2">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-slate-300 text-sm">Bagmati Province</span>
                        <span class="text-red-400 font-bold">45%</span>
                    </div>
                    <div class="w-full bg-slate-800 rounded-full h-1">
                        <div class="bg-red-500 h-1 rounded-full w-[45%]"></div>
                    </div>
                </div>
                
                <div class="border-b border-slate-700 pb-2">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-slate-300 text-sm">Lumbini Province</span>
                        <span class="text-orange-400 font-bold">25%</span>
                    </div>
                    <div class="w-full bg-slate-800 rounded-full h-1">
                        <div class="bg-orange-500 h-1 rounded-full w-[25%]"></div>
                    </div>
                </div>

                <div class="border-b border-slate-700 pb-2">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-slate-300 text-sm">Gandaki Province</span>
                        <span class="text-yellow-400 font-bold">15%</span>
                    </div>
                    <div class="w-full bg-slate-800 rounded-full h-1">
                        <div class="bg-yellow-500 h-1 rounded-full w-[15%]"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-slate-300 text-sm">Koshi Province</span>
                        <span class="text-blue-400 font-bold">10%</span>
                    </div>
                    <div class="w-full bg-slate-800 rounded-full h-1">
                        <div class="bg-blue-500 h-1 rounded-full w-[10%]"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-panel p-6 bg-slate-800/50">
            <h3 class="cyber-font text-purple-400 mb-2 text-sm tracking-wider uppercase">Live Satellite Sync</h3>
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></div>
                <span class="text-xs text-slate-400 cyber-font">CONNECTION STABLE</span>
            </div>
            <p class="text-xs text-slate-500 mt-4 leading-relaxed">Map data is synced directly with external monitoring nodes and ISP logs across Nepal.</p>
        </div>
    </div>

    <!-- Map Container -->
    <div class="lg:col-span-3 glass-panel p-2 relative overflow-hidden">
        <div id="map" class="w-full h-full rounded-lg relative z-10" style="background-color: #050b14;"></div>
        
        <!-- HUD Overlays -->
        <div class="absolute top-6 left-6 z-20 pointer-events-none">
            <div class="text-cyan-400 cyber-font text-xl shadow-black tracking-widest" style="text-shadow: 0 0 10px black;">NEPAL REGION</div>
            <div class="text-slate-300 text-xs cyber-font mt-1">LAT 28.3949° N | LNG 84.1240° E</div>
        </div>
        
        <div class="absolute bottom-6 right-6 z-20 pointer-events-none">
            <div class="flex gap-2">
                <div class="w-2 h-8 bg-cyan-500 opacity-80"></div>
                <div class="w-2 h-6 bg-purple-500 opacity-60"></div>
                <div class="w-2 h-4 bg-red-500 opacity-40"></div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Darken map tiles for cyber look */
    .leaflet-layer,
    .leaflet-control-zoom-in,
    .leaflet-control-zoom-out,
    .leaflet-control-attribution {
        filter: invert(100%) hue-rotate(180deg) brightness(95%) contrast(120%);
    }
    .leaflet-container {
        background: #050b14;
        font-family: 'Orbitron', sans-serif;
    }
</style>

<script>
    // Initialize Map centered on Nepal
    const map = L.map('map', {
        zoomControl: false
    }).setView([28.3949, 84.1240], 6);

    L.control.zoom({
        position: 'bottomleft'
    }).addTo(map);

    // Dark styled map tiles (CartoDB Dark Matter equivalent by using filter in CSS)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Generate random heatmap data points around Nepal (Kathmandu, Pokhara, Butwal, Biratnagar)
    // Format: [lat, lng, intensity]
    const heatData = [
        // Kathmandu valley cluster (High intensity)
        ...Array.from({length: 150}, () => [27.7172 + (Math.random()-0.5)*0.2, 85.3240 + (Math.random()-0.5)*0.2, Math.random()]),
        // Pokhara cluster
        ...Array.from({length: 80}, () => [28.2096 + (Math.random()-0.5)*0.2, 83.9856 + (Math.random()-0.5)*0.2, Math.random() * 0.8]),
        // Butwal/Bhairahawa
        ...Array.from({length: 60}, () => [27.7006 + (Math.random()-0.5)*0.15, 83.4484 + (Math.random()-0.5)*0.15, Math.random() * 0.7]),
        // Biratnagar
        ...Array.from({length: 50}, () => [26.4525 + (Math.random()-0.5)*0.1, 87.2718 + (Math.random()-0.5)*0.1, Math.random() * 0.6]),
        // Random sparse points
        ...Array.from({length: 100}, () => [26.5 + Math.random()*3, 80.5 + Math.random()*7, Math.random() * 0.3])
    ];

    // Heatmap Layer
    const heat = L.heatLayer(heatData, {
        radius: 20,
        blur: 15,
        maxZoom: 10,
        gradient: {
            0.4: '#00f0ff', // Cyan
            0.6: '#bc13fe', // Purple
            0.8: '#f97316', // Orange
            1.0: '#ef4444'  // Red
        }
    }).addTo(map);
    
    // Add a pulsing marker for a critical event in Kathmandu
    const iconHtml = `<div class="w-4 h-4 rounded-full bg-red-500 shadow-[0_0_15px_#ef4444] animate-pulse border-2 border-white"></div>`;
    const customIcon = L.divIcon({
        html: iconHtml,
        className: 'custom-div-icon',
        iconSize: [16, 16],
        iconAnchor: [8, 8]
    });
    L.marker([27.7172, 85.3240], {icon: customIcon}).addTo(map)
        .bindPopup('<div class="cyber-font text-xs p-1">CRITICAL: Server Breach Detected</div>');

</script>

<?php include '../includes/footer.php'; ?>
