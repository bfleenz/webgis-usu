<?php $__env->startSection('title', 'Peta Interaktif - SacredUSU'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .leaflet-control-zoom {
        display: none; 
    }
    .leaflet-popup-content-wrapper {
        padding: 0 !important;
        background: #1e1e1e;
        border: 1px solid #374151;
        border-radius: 12px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
        overflow: hidden;
    }
    .leaflet-popup-content {
        margin: 0 !important;
        width: 256px !important;
    }
    .leaflet-popup-tip {
        background: #1e1e1e;
        border: 1px solid #374151;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<main class="pt-16 min-h-screen flex flex-col">
    <!-- Header Section -->
    <div class="px-4 md:px-8 py-6 max-w-7xl mx-auto w-full">
        <h1 class="font-heading text-2xl md:text-3xl font-bold text-white mb-2">Peta Lokasi</h1>
        <p class="text-gray-400 text-sm md:text-base">Temukan tempat ibadah di sekitar Universitas Sumatera Utara dengan mudah.</p>
    </div>

    <!-- Map Layout -->
    <div class="flex-1 px-4 md:px-8 pb-8 max-w-7xl mx-auto w-full flex flex-col md:flex-row gap-6">
        
        <!-- Map Canvas Container -->
        <div class="flex-1 h-[500px] md:h-[650px] relative rounded-2xl overflow-hidden border border-surface-border shadow-lg">
            <div id="map" class="w-full h-full z-10 relative"></div>
            
            <!-- Map Controls -->
            <div class="absolute bottom-6 right-6 flex flex-col gap-3 z-40">
                <button onclick="centerMap()" class="w-10 h-10 bg-surface/90 backdrop-blur border border-surface-border rounded-lg flex items-center justify-center text-primary shadow-lg hover:bg-surface transition-colors active:scale-95" title="Pusatkan Peta">
                    <span class="material-symbols-outlined text-sm">my_location</span>
                </button>
                <div class="flex flex-col bg-surface/90 backdrop-blur border border-surface-border rounded-lg shadow-lg overflow-hidden">
                    <button onclick="map.zoomIn()" class="w-10 h-10 flex items-center justify-center text-gray-300 hover:text-white hover:bg-surface-border transition-colors active:scale-95">
                        <span class="material-symbols-outlined text-sm">add</span>
                    </button>
                    <div class="w-full h-[1px] bg-surface-border"></div>
                    <button onclick="map.zoomOut()" class="w-10 h-10 flex items-center justify-center text-gray-300 hover:text-white hover:bg-surface-border transition-colors active:scale-95">
                        <span class="material-symbols-outlined text-sm">remove</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="w-full bg-surface border-t border-surface-border py-8 mt-auto">
        <div class="flex flex-col md:flex-row justify-between items-center px-4 md:px-8 max-w-7xl mx-auto gap-4">
            <div class="font-heading text-xl font-bold text-primary">SacredUSU</div>
            <div class="text-gray-400 text-sm">&copy; <?php echo e(date('Y')); ?> WebGIS Universitas Sumatera Utara</div>
        </div>
    </footer>

    <!-- SideNavBar (Triggered by Hamburger globally) -->
    <aside class="fixed left-0 top-16 h-[calc(100vh-64px)] w-72 bg-surface/95 backdrop-blur-xl border-r border-surface-border shadow-2xl z-[2000] flex flex-col p-6 gap-6 transition-transform -translate-x-full overflow-y-auto" id="sidebar">
        
        <!-- Mobile Main Nav -->
        <div class="flex flex-col gap-2 md:hidden mb-2 pb-4 border-b border-surface-border">
            <h2 class="font-heading text-lg text-white font-bold mb-1">Navigasi Utama</h2>
            <a href="<?php echo e(route('home')); ?>" class="text-gray-300 hover:bg-surface-border rounded-xl font-medium flex items-center gap-3 px-4 py-2 transition-all">
                <span class="material-symbols-outlined text-[20px]">home</span>
                <span>Beranda</span>
            </a>
            <a href="<?php echo e(route('dashboard')); ?>" class="text-gray-300 hover:bg-surface-border rounded-xl font-medium flex items-center gap-3 px-4 py-2 transition-all">
                <span class="material-symbols-outlined text-[20px]">dashboard</span>
                <span>Dashboard</span>
            </a>
        </div>

        <div class="flex flex-col gap-1">
            <h2 class="font-heading text-xl text-primary font-bold">Filter Kategori</h2>
            <p class="text-sm text-gray-400">Pilih jenis tempat ibadah</p>
        </div>
        
        <div class="relative w-full mb-2">
            <input type="text" id="searchInput" class="w-full bg-background border border-surface-border rounded-xl py-3 px-10 text-white focus:outline-none focus:border-primary transition-all text-sm" placeholder="Cari lokasi...">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-lg">search</span>
        </div>

        <div class="flex flex-col gap-2 overflow-y-auto">
            <button onclick="filterCategory('all')" id="filter-all" class="filter-btn bg-primary/20 text-primary border border-primary/30 rounded-xl font-medium flex items-center gap-3 p-3 w-full text-left transition-all">
                <span class="material-symbols-outlined text-sm">filter_list</span>
                <span>Semua Lokasi</span>
            </button>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button onclick="filterCategory('<?php echo e($category); ?>')" id="filter-<?php echo e(Str::slug($category)); ?>" class="filter-btn text-gray-300 hover:bg-surface-border rounded-xl font-medium flex items-center gap-3 p-3 w-full text-left transition-all bg-transparent border border-transparent">
                <?php if($category == 'Masjid'): ?>
                    <span class="material-symbols-outlined text-sm">mosque</span>
                <?php elseif($category == 'Gereja'): ?>
                    <span class="material-symbols-outlined text-sm">church</span>
                <?php elseif($category == 'Vihara' || $category == 'Klenteng'): ?>
                    <span class="material-symbols-outlined text-sm">temple_buddhist</span>
                <?php elseif($category == 'Pura'): ?>
                    <span class="material-symbols-outlined text-sm">temple_hindu</span>
                <?php else: ?>
                    <span class="material-symbols-outlined text-sm">place</span>
                <?php endif; ?>
                <span><?php echo e($category); ?></span>
            </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </aside>
</main>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let map;
    let markersLayer;
    
    // Parse URL parameters for initial filter
    const urlParams = new URLSearchParams(window.location.search);
    let currentCategory = urlParams.get('category') || 'all';
    let currentSearch = urlParams.get('search') || '';
    
    // Titik awal: Pondok Betani, Gg. Susuk VI, Medan
    const centerLat = <?php echo e($usuCenter['latitude'] ?? 3.5670); ?>;
    const centerLng = <?php echo e($usuCenter['longitude'] ?? 98.6360); ?>;

    function initMap() {
        map = L.map('map', {
            zoomControl: false 
        }).setView([centerLat, centerLng], 15);

        // Standard Google Maps tiles
        L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google Maps'
        }).addTo(map);

        // Pre-fill search input if exists in URL
        if(currentSearch) {
            document.getElementById('searchInput').value = currentSearch;
        }

        // Tambahkan Marker Khusus untuk Pusat (Pondok Betani)
        const centerIcon = L.divIcon({
            html: `<div class="relative flex items-center justify-center">
                    <div class="absolute w-12 h-12 bg-white/20 rounded-full animate-ping"></div>
                    <div class="relative w-8 h-8 bg-white rounded-full flex items-center justify-center text-primary shadow-[0_0_15px_rgba(255,255,255,0.5)] border-2 border-primary">
                        <span class="material-symbols-outlined text-[16px]">my_location</span>
                    </div>
                  </div>`,
            className: 'bg-transparent border-0',
            iconSize: [32, 32],
            iconAnchor: [16, 16],
            popupAnchor: [0, -16]
        });
        L.marker([centerLat, centerLng], {icon: centerIcon, zIndexOffset: 1000})
         .bindPopup('<div class="font-bold text-center text-black">Titik Pusat Pencarian<br><span class="text-xs font-normal text-gray-700">Pondok Betani (Gg. Susuk VI)</span></div>')
         .addTo(map);

        // Initialize filter UI based on URL
        updateFilterUI(currentCategory);
        loadMarkers();
    }

    function centerMap() {
        if (map) {
            map.flyTo([centerLat, centerLng], 15);
        }
    }

    function loadMarkers() {
        const params = new URLSearchParams();
        if (currentCategory !== 'all') {
            params.append('category', currentCategory);
        }
        if (currentSearch) {
            params.append('search', currentSearch);
        }

        fetch('/map/geojson?' + params.toString())
            .then(response => response.json())
            .then(data => {
                if (markersLayer) {
                    map.removeLayer(markersLayer);
                }

                markersLayer = L.geoJSON(data, {
                    pointToLayer: function(feature, latlng) {
                        return createCustomMarker(feature, latlng);
                    },
                    onEachFeature: function(feature, layer) {
                        const props = feature.properties;
                        
                        let fallbackPhoto = 'https://images.unsplash.com/photo-1548013146-72479768bada?q=80&w=400&auto=format&fit=crop';
                        if (props.category === 'Gereja') {
                            fallbackPhoto = 'https://images.unsplash.com/photo-1437603568260-1950d3ca6eab?q=80&w=400&auto=format&fit=crop';
                        } else if (props.category === 'Vihara' || props.category === 'Klenteng') {
                            fallbackPhoto = 'https://images.unsplash.com/photo-1548625361-9c6a1e355c27?q=80&w=400&auto=format&fit=crop';
                        } else if (props.category === 'Pura') {
                            fallbackPhoto = 'https://images.unsplash.com/photo-1534444557997-60e0a5da3597?q=80&w=400&auto=format&fit=crop';
                        }
                        const photoUrl = props.photo ? '/storage/' + props.photo : fallbackPhoto;
                        
                        let bgColor = '#3b82f6';
                        if (props.category === 'Gereja') bgColor = '#a855f7';
                        else if (props.category === 'Vihara' || props.category === 'Klenteng') bgColor = '#f97316';
                        else if (props.category === 'Pura') bgColor = '#ef4444';
                        
                        const popupContent = `
                            <div class="w-full flex flex-col">
                                <div class="h-32 w-full relative">
                                    <img src="${photoUrl}" class="w-full h-full object-cover" alt="Cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#1e1e1e] via-[#1e1e1e]/20 to-transparent"></div>
                                    <span class="absolute bottom-3 left-4 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow border border-white/20 backdrop-blur-sm z-10" style="background-color: ${bgColor};">${props.category}</span>
                                </div>
                                <div class="p-4 bg-[#1e1e1e]">
                                    <h3 class="font-heading font-bold text-sm mb-1.5 text-white leading-snug">${props.name}</h3>
                                    <p class="text-xs text-gray-400 flex items-start gap-1.5 mb-4 line-clamp-2 leading-relaxed">
                                        <span class="material-symbols-outlined text-[14px] shrink-0">location_on</span>
                                        ${props.address}
                                    </p>
                                    <div class="flex gap-2 w-full">
                                        <a href="/map/${props.id}" class="flex-1 bg-primary text-white text-center text-xs font-semibold py-2 rounded-lg transition-colors hover:bg-primary-hover shadow-lg">Detail</a>
                                        <a href="https://www.google.com/maps/dir/?api=1&destination=${props.latitude},${props.longitude}" target="_blank" class="flex-1 bg-surface-border text-white text-center text-xs font-semibold py-2 rounded-lg transition-colors hover:bg-gray-600 shadow-lg">Rute GPS</a>
                                    </div>
                                </div>
                            </div>
                        `;
                        layer.bindPopup(popupContent);
                    }
                }).addTo(map);

                // Auto fit bounds if searching
                if (data.features && data.features.length > 0 && currentSearch !== '') {
                    map.fitBounds(markersLayer.getBounds(), { padding: [50, 50], maxZoom: 17 });
                }
            })
            .catch(error => {
                console.error('Error loading markers:', error);
            });
    }

    function createCustomMarker(feature, latlng) {
        const category = feature.properties.category;
        
        let bgColor = '#3b82f6'; // default primary
        let iconName = 'place';

        if (category === 'Masjid') {
            iconName = 'mosque';
            bgColor = '#3b82f6'; // blue
        } else if (category === 'Gereja') {
            iconName = 'church';
            bgColor = '#a855f7'; // purple
        } else if (category === 'Vihara' || category === 'Klenteng') {
            iconName = 'temple_buddhist';
            bgColor = '#f97316'; // orange
        } else if (category === 'Pura') {
            iconName = 'temple_hindu';
            bgColor = '#ef4444'; // red
        }

        const html = `
            <div class="relative w-8 h-8 rounded-full flex items-center justify-center text-white shadow-md border-2 border-white" style="background-color: ${bgColor};">
                <span class="material-symbols-outlined text-[16px]">${iconName}</span>
            </div>
        `;

        const icon = L.divIcon({
            html: html,
            className: 'bg-transparent border-0',
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32]
        });

        return L.marker(latlng, { icon: icon });
    }

    function updateFilterUI(category) {
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('bg-primary/20', 'text-primary', 'border-primary/30');
            btn.classList.add('text-gray-300', 'border-transparent');
            btn.classList.remove('border');
        });
        
        const slug = category === 'all' ? 'all' : category.toLowerCase().replace(/ /g, '-');
        const activeBtn = document.getElementById('filter-' + slug);
        if(activeBtn) {
            activeBtn.classList.remove('text-gray-300', 'border-transparent');
            activeBtn.classList.add('bg-primary/20', 'text-primary', 'border-primary/30', 'border');
        }
    }

    function filterCategory(category) {
        currentCategory = category;
        updateFilterUI(category);
        
        // Update URL state
        const url = new URL(window.location);
        if(category === 'all') url.searchParams.delete('category');
        else url.searchParams.set('category', category);
        window.history.pushState({}, '', url);

        loadMarkers();
    }

    let searchTimeout;
    document.getElementById('searchInput').addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentSearch = e.target.value;
            
            // Update URL state
            const url = new URL(window.location);
            if(currentSearch === '') url.searchParams.delete('search');
            else url.searchParams.set('search', currentSearch);
            window.history.pushState({}, '', url);

            loadMarkers();
        }, 500);
    });

    document.addEventListener('DOMContentLoaded', function() {
        initMap();
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\AplicationLaptop\Projects\WebGIS\webgis-usu\resources\views/map/index.blade.php ENDPATH**/ ?>