<?php $__env->startSection('title', 'Beranda - SacredUSU'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .card-panel {
        background: #1e1e1e;
        border: 1px solid #374151;
        border-radius: 1rem;
    }
    .hero-bg {
        background-image: linear-gradient(rgba(18, 18, 18, 0.8), rgba(18, 18, 18, 0.9)), url('https://images.unsplash.com/photo-1568283594040-3575635f1107?q=80&w=1920&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<main class="pt-16 min-h-screen">
    <!-- Hero Section -->
    <section class="relative min-h-[70vh] flex flex-col items-center justify-center px-4 md:px-8 py-20 overflow-hidden hero-bg">
        <div class="relative z-10 text-center max-w-4xl space-y-6 mx-auto">
            <h1 class="font-heading text-4xl md:text-5xl lg:text-6xl text-white font-bold leading-tight">
                Peta Tempat Ibadah<br/><span class="text-primary">Universitas Sumatera Utara</span>
            </h1>
            <p class="text-lg text-gray-300 max-w-2xl mx-auto">
                Sistem informasi geografis untuk menemukan lokasi masjid, gereja, vihara, dan pura di sekitar kampus Universitas Sumatera Utara.
            </p>
            
            <!-- Modern Search Bar -->
            <form action="<?php echo e(route('map.index')); ?>" method="GET" class="mt-8 bg-surface p-2 rounded-xl border border-surface-border flex flex-col md:flex-row gap-2 max-w-3xl mx-auto shadow-lg w-full">
                <div class="flex-1 flex items-center px-4 bg-background rounded-lg border border-surface-border focus-within:border-primary transition-colors">
                    <span class="material-symbols-outlined text-gray-400">search</span>
                    <input name="search" type="text" class="w-full bg-transparent border-none focus:ring-0 text-white placeholder-gray-500 py-3 px-3" placeholder="Cari nama lokasi ibadah..." />
                </div>
                <button type="submit" class="bg-primary text-white px-8 py-3 rounded-lg font-semibold hover:bg-primary-hover active:scale-95 transition-all">
                    Cari Lokasi
                </button>
            </form>
            
            <!-- Category Filters -->
            <div class="flex flex-wrap justify-center gap-3 mt-6">
                <a href="<?php echo e(route('map.index')); ?>" class="card-panel px-5 py-2 flex items-center gap-2 hover:border-primary transition-all">
                    <span class="material-symbols-outlined text-primary text-sm">explore</span>
                    <span class="text-sm font-medium">Semua</span>
                </a>
                <a href="<?php echo e(route('map.index', ['category' => 'Masjid'])); ?>" class="card-panel px-5 py-2 flex items-center gap-2 hover:border-primary transition-all">
                    <span class="material-symbols-outlined text-gray-400 text-sm">mosque</span>
                    <span class="text-sm font-medium">Masjid</span>
                </a>
                <a href="<?php echo e(route('map.index', ['category' => 'Gereja'])); ?>" class="card-panel px-5 py-2 flex items-center gap-2 hover:border-primary transition-all">
                    <span class="material-symbols-outlined text-gray-400 text-sm">church</span>
                    <span class="text-sm font-medium">Gereja</span>
                </a>
                <a href="<?php echo e(route('map.index', ['category' => 'Pura'])); ?>" class="card-panel px-5 py-2 flex items-center gap-2 hover:border-primary transition-all">
                    <span class="material-symbols-outlined text-gray-400 text-sm">temple_hindu</span>
                    <span class="text-sm font-medium">Pura</span>
                </a>
                <a href="<?php echo e(route('map.index', ['category' => 'Vihara'])); ?>" class="card-panel px-5 py-2 flex items-center gap-2 hover:border-primary transition-all">
                    <span class="material-symbols-outlined text-gray-400 text-sm">temple_buddhist</span>
                    <span class="text-sm font-medium">Vihara</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="max-w-7xl mx-auto px-4 md:px-8 py-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="card-panel p-8 hover:border-primary transition-all">
                <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary">location_on</span>
                </div>
                <h3 class="font-heading text-xl font-bold mb-3 text-white">Lokasi Terverifikasi</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Data titik lokasi yang disesuaikan dengan posisi sebenarnya untuk memastikan keakuratan pemetaan tempat ibadah.</p>
            </div>
            
            <div class="card-panel p-8 hover:border-primary transition-all">
                <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary">search</span>
                </div>
                <h3 class="font-heading text-xl font-bold mb-3 text-white">Pencarian Mudah</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Fasilitas filter kategori dan pencarian teks memudahkan Anda menemukan tempat ibadah terdekat.</p>
            </div>
            
            <div class="card-panel p-8 hover:border-primary transition-all">
                <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-primary">devices</span>
                </div>
                <h3 class="font-heading text-xl font-bold mb-3 text-white">Tampilan Responsif</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Aplikasi WebGIS ini dirancang untuk dapat diakses dengan nyaman melalui perangkat desktop maupun smartphone.</p>
            </div>
        </div>
    </section>

    <!-- Map Preview Section -->
    <section class="max-w-7xl mx-auto px-4 md:px-8 pb-24">
        <div class="mb-8 text-center md:text-left">
            <h2 class="font-heading text-3xl font-bold text-white mb-2">Jelajahi Peta</h2>
            <p class="text-gray-400">Lihat persebaran tempat ibadah di sekitar Universitas Sumatera Utara.</p>
        </div>
        
        <div class="relative w-full h-[400px] md:h-[500px] rounded-2xl overflow-hidden card-panel border-surface-border shadow-lg">
            <div id="homeMap" class="w-full h-full z-10"></div>
            
            <div class="absolute bottom-6 left-0 w-full flex justify-center z-40 pointer-events-none">
                <a href="<?php echo e(route('map.index')); ?>" class="bg-primary text-white px-8 py-3 rounded-full font-bold shadow-xl flex items-center gap-2 transform hover:scale-105 transition-transform duration-300 pointer-events-auto hover:bg-primary-hover">
                    <span class="material-symbols-outlined">map</span>
                    Buka Peta Interaktif Penuh
                </a>
            </div>
        </div>
    </section>
</main>

<!-- SideNavBar (Hidden by default, triggered by hamburger) -->
<aside class="flex flex-col p-6 gap-6 fixed left-0 top-16 h-[calc(100vh-64px)] w-72 bg-surface/95 backdrop-blur-xl border-r border-surface-border shadow-2xl z-[2000] transition-transform -translate-x-full overflow-y-auto" id="sideNav">
    <div class="flex flex-col gap-2 md:hidden mb-2 pb-4 border-b border-surface-border">
        <h2 class="font-heading text-lg text-white font-bold mb-1">Navigasi Utama</h2>
        <a href="<?php echo e(route('home')); ?>" class="text-gray-300 hover:bg-surface-border rounded-xl font-medium flex items-center gap-3 px-4 py-2 transition-all">
            <span class="material-symbols-outlined text-[20px]">home</span>
            <span>Beranda</span>
        </a>
        <a href="<?php echo e(route('map.index')); ?>" class="text-gray-300 hover:bg-surface-border rounded-xl font-medium flex items-center gap-3 px-4 py-2 transition-all">
            <span class="material-symbols-outlined text-[20px]">map</span>
            <span>Peta Lokasi</span>
        </a>
        <a href="<?php echo e(route('dashboard')); ?>" class="text-gray-300 hover:bg-surface-border rounded-xl font-medium flex items-center gap-3 px-4 py-2 transition-all">
            <span class="material-symbols-outlined text-[20px]">dashboard</span>
            <span>Dashboard</span>
        </a>
    </div>

    <div class="flex flex-col gap-1 mb-2">
        <h2 class="font-heading text-xl text-primary font-bold">Kategori</h2>
        <p class="text-sm text-gray-400">Pilih tempat ibadah</p>
    </div>
    <div class="flex flex-col gap-2">
        <a href="<?php echo e(route('map.index')); ?>" class="bg-primary/10 text-primary rounded-xl font-medium flex items-center gap-3 px-4 py-3 hover:bg-primary/20 transition-all">
            <span class="material-symbols-outlined">explore</span>
            <span>Semua</span>
        </a>
        <a href="<?php echo e(route('map.index', ['category' => 'Masjid'])); ?>" class="text-gray-300 hover:bg-surface-border rounded-xl font-medium flex items-center gap-3 px-4 py-3 transition-all">
            <span class="material-symbols-outlined">mosque</span>
            <span>Masjid</span>
        </a>
        <a href="<?php echo e(route('map.index', ['category' => 'Gereja'])); ?>" class="text-gray-300 hover:bg-surface-border rounded-xl font-medium flex items-center gap-3 px-4 py-3 transition-all">
            <span class="material-symbols-outlined">church</span>
            <span>Gereja</span>
        </a>
        <a href="<?php echo e(route('map.index', ['category' => 'Vihara'])); ?>" class="text-gray-300 hover:bg-surface-border rounded-xl font-medium flex items-center gap-3 px-4 py-3 transition-all">
            <span class="material-symbols-outlined">temple_buddhist</span>
            <span>Vihara</span>
        </a>
        <a href="<?php echo e(route('map.index', ['category' => 'Pura'])); ?>" class="text-gray-300 hover:bg-surface-border rounded-xl font-medium flex items-center gap-3 px-4 py-3 transition-all">
            <span class="material-symbols-outlined">temple_hindu</span>
            <span>Pura</span>
        </a>
    </div>
</aside>

<!-- Footer -->
<footer class="w-full bg-surface border-t border-surface-border py-8">
    <div class="flex flex-col md:flex-row justify-between items-center px-4 md:px-8 max-w-7xl mx-auto gap-4">
        <div class="font-heading text-xl font-bold text-primary">SacredUSU</div>
        <div class="text-gray-400 text-sm">&copy; <?php echo e(date('Y')); ?> WebGIS Universitas Sumatera Utara</div>
    </div>
</footer>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Titik awal: Pondok Betani, Gg. Susuk VI, Medan
        const centerLat = 3.5670;
        const centerLng = 98.6360;
        
        const homeMap = L.map('homeMap', {
            zoomControl: false,
            scrollWheelZoom: false,
            dragging: false
        }).setView([centerLat, centerLng], 14);

        L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google Maps'
        }).addTo(homeMap);

        // Fetch minimal data for preview
        fetch('/map/geojson')
            .then(res => res.json())
            .then(data => {
                L.geoJSON(data, {
                    pointToLayer: function(feature, latlng) {
                        const category = feature.properties.category;
                        let bgColor = '#3b82f6';
                        
                        if (category === 'Masjid') bgColor = '#3b82f6';
                        else if (category === 'Gereja') bgColor = '#a855f7';
                        else if (category === 'Vihara' || category === 'Klenteng') bgColor = '#f97316';
                        else if (category === 'Pura') bgColor = '#ef4444';

                        const icon = L.divIcon({
                            html: `<div style="background-color: ${bgColor}; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 5px rgba(0,0,0,0.5);"></div>`,
                            className: 'bg-transparent border-0',
                            iconSize: [12, 12],
                            iconAnchor: [6, 6]
                        });
                        return L.marker(latlng, { icon: icon });
                    }
                }).addTo(homeMap);
            });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\AplicationLaptop\Projects\WebGIS\webgis-usu\resources\views/home.blade.php ENDPATH**/ ?>