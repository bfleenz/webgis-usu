@extends('layouts.app')

@section('title', $place->name . ' - SacredUSU')

@push('styles')
<style>
    .card-panel {
        background: #1e1e1e;
        border: 1px solid #374151;
        border-radius: 1rem;
    }
    #detailMap {
        height: 100%;
        min-height: 350px;
        border-radius: 1rem;
        z-index: 10;
    }
    .leaflet-container {
        background-color: #121212;
    }
    .hero-gradient {
        background: linear-gradient(to top, #121212 0%, transparent 100%);
    }
</style>
@endpush

@section('content')
<main class="min-h-screen pb-16">
    
    <!-- Hero Image Section -->
    <div class="relative w-full h-[40vh] md:h-[50vh] bg-surface-border">
        @if($place->photo)
            <img src="{{ asset('storage/' . $place->photo) }}" 
                 alt="{{ $place->name }}" 
                 class="w-full h-full object-cover"
                 onerror="this.src='https://images.unsplash.com/photo-1548013146-72479768bada?q=80&w=1920&auto=format&fit=crop'">
        @else
            @php
                $fallbackImage = 'https://images.unsplash.com/photo-1548013146-72479768bada?q=80&w=1920&auto=format&fit=crop'; // Default/Masjid
                if ($place->category == 'Gereja') {
                    $fallbackImage = 'https://images.unsplash.com/photo-1437603568260-1950d3ca6eab?q=80&w=1920&auto=format&fit=crop'; // Gereja
                } elseif ($place->category == 'Vihara' || $place->category == 'Klenteng') {
                    $fallbackImage = 'https://images.unsplash.com/photo-1548625361-9c6a1e355c27?q=80&w=1920&auto=format&fit=crop'; // Vihara
                } elseif ($place->category == 'Pura') {
                    $fallbackImage = 'https://images.unsplash.com/photo-1534444557997-60e0a5da3597?q=80&w=1920&auto=format&fit=crop'; // Pura
                }
            @endphp
            <img src="{{ $fallbackImage }}" 
                 alt="{{ $place->name }}" 
                 class="w-full h-full object-cover opacity-50">
        @endif
        
        <!-- Gradient overlay -->
        <div class="absolute inset-0 hero-gradient"></div>
        
        <!-- Back Button Overlay -->
        <div class="absolute top-20 left-4 md:left-8 z-20">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('worship_places.index') }}" 
               class="inline-flex items-center gap-2 bg-black/40 hover:bg-black/70 backdrop-blur-md text-white px-4 py-2 rounded-xl transition-all border border-white/10 group">
                <span class="material-symbols-outlined text-[20px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
                <span class="text-sm font-medium">Kembali</span>
            </a>
        </div>
        
        <!-- Title & Badges -->
        <div class="absolute bottom-0 left-0 w-full p-4 md:p-8 max-w-7xl mx-auto z-20 flex flex-col md:flex-row justify-between items-end gap-4">
            <div class="w-full md:w-auto">
                <div class="flex flex-wrap items-center gap-3 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider shadow-lg
                        {{ $place->category == 'Masjid' ? 'bg-blue-600 text-white' : 
                          ($place->category == 'Gereja' ? 'bg-purple-600 text-white' : 'bg-primary text-white') }}">
                        {{ $place->category }}
                    </span>
                    @if($place->is_active)
                        <span class="flex items-center gap-1.5 text-green-400 text-xs font-bold bg-green-500/20 px-3 py-1.5 rounded-full border border-green-500/30 shadow-lg backdrop-blur-sm">
                            <span class="w-2 h-2 rounded-full bg-green-400"></span>
                            Aktif
                        </span>
                    @else
                        <span class="flex items-center gap-1.5 text-red-400 text-xs font-bold bg-red-500/20 px-3 py-1.5 rounded-full border border-red-500/30 shadow-lg backdrop-blur-sm">
                            <span class="w-2 h-2 rounded-full bg-red-400"></span>
                            Tidak Aktif
                        </span>
                    @endif
                </div>
                <h1 class="font-heading text-3xl md:text-5xl font-bold text-white leading-tight drop-shadow-xl">{{ $place->name }}</h1>
            </div>
            
            @auth
            <div class="flex gap-3 shrink-0">
                <a href="{{ route('worship_places.edit', $place->id) }}" class="flex items-center gap-2 bg-surface/80 hover:bg-surface backdrop-blur-md text-white px-5 py-2.5 rounded-xl font-semibold border border-white/10 shadow-xl transition-all">
                    <span class="material-symbols-outlined text-[20px]">edit</span>
                    Edit
                </a>
                <form action="{{ route('worship_places.destroy', $place->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center gap-2 bg-red-500/80 hover:bg-red-600 backdrop-blur-md text-white border border-red-500/50 shadow-xl px-5 py-2.5 rounded-xl font-semibold transition-all">
                        <span class="material-symbols-outlined text-[20px]">delete</span>
                        Hapus
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </div>

    <!-- Content Area -->
    <div class="max-w-7xl mx-auto px-4 md:px-8 mt-8 md:mt-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column: Details -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Main Info Card -->
                <div class="card-panel p-6 md:p-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-full blur-3xl -mr-10 -mt-10"></div>
                    
                    <h3 class="text-sm font-bold text-primary uppercase tracking-wider mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">menu_book</span>
                        Tentang Tempat Ibadah
                    </h3>
                    
                    @if($place->description)
                        <p class="text-gray-300 leading-relaxed text-base md:text-lg">{{ $place->description }}</p>
                    @else
                        <p class="text-gray-500 italic">Deskripsi lengkap belum tersedia untuk tempat ibadah ini.</p>
                    @endif
                    
                    <div class="h-[1px] w-full bg-surface-border my-8"></div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0 border border-primary/20">
                                <span class="material-symbols-outlined text-primary text-2xl">location_on</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Alamat Lengkap</h4>
                                <p class="text-white font-medium">{{ $place->address ?? 'Data belum tersedia' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0 border border-primary/20">
                                <span class="material-symbols-outlined text-primary text-2xl">schedule</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Jam Operasional</h4>
                                @if($place->operational_hours)
                                    <p class="text-white font-medium">{{ $place->operational_hours }}</p>
                                @else
                                    <p class="text-gray-500 italic text-sm mt-1">Data belum tersedia</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0 border border-primary/20">
                                <span class="material-symbols-outlined text-primary text-2xl">call</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Kontak Informasi</h4>
                                @if($place->contact)
                                    <p class="text-white font-medium">{{ $place->contact }}</p>
                                @else
                                    <p class="text-gray-500 italic text-sm mt-1">Data belum tersedia</p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0 border border-primary/20">
                                <span class="material-symbols-outlined text-primary text-2xl">my_location</span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Koordinat GPS</h4>
                                <div class="bg-background rounded text-sm text-gray-300 px-2 py-1 border border-surface-border inline-block mt-1">
                                    {{ $place->latitude }}, {{ $place->longitude }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Map & Actions -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Mini Map (High Precision) -->
                <div class="card-panel overflow-hidden flex flex-col p-1">
                    <div class="relative rounded-[12px] overflow-hidden">
                        <div id="detailMap"></div>
                        <div class="absolute bottom-4 left-0 w-full flex justify-center z-[400]">
                            <a href="https://www.google.com/maps/search/?api=1&query={{ $place->latitude }},{{ $place->longitude }}" 
                               target="_blank"
                               class="flex items-center gap-2 bg-blue-600/90 hover:bg-blue-600 backdrop-blur text-white text-sm font-bold py-2.5 px-6 rounded-full shadow-lg transition-all border border-blue-400/30">
                                <span class="material-symbols-outlined text-[18px]">directions</span>
                                Buka Google Maps
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Share -->
                <div class="card-panel p-6">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-surface-border pb-3">Bagikan Halaman</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <button onclick="shareWhatsApp()" class="flex flex-col items-center justify-center gap-2 bg-[#25D366]/10 hover:bg-[#25D366]/20 border border-[#25D366]/30 text-[#25D366] font-medium py-3 rounded-xl transition-all">
                            <span class="material-symbols-outlined text-[24px]">forum</span>
                            <span class="text-xs font-bold">WhatsApp</span>
                        </button>
                        <button onclick="copyLink()" class="flex flex-col items-center justify-center gap-2 bg-surface-border/50 hover:bg-surface-border text-white font-medium py-3 rounded-xl transition-all">
                            <span class="material-symbols-outlined text-[24px]">link</span>
                            <span class="text-xs font-bold">Salin Link</span>
                        </button>
                    </div>
                </div>

                <!-- Meta Info -->
                <div class="card-panel p-6 bg-surface/50 border-dashed">
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Informasi Sistem</h3>
                    <div class="space-y-2 text-xs">
                        @if($place->creator)
                        <div class="flex justify-between items-center text-gray-400">
                            <span>Ditambahkan oleh</span>
                            <span class="font-semibold text-gray-300">{{ $place->creator->name }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center text-gray-400">
                            <span>Dibuat pada</span>
                            <span class="font-semibold text-gray-300">{{ $place->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-gray-400">
                            <span>Pembaruan terakhir</span>
                            <span class="font-semibold text-gray-300">{{ $place->updated_at->format('d M Y, H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    // Initialize map with high zoom for precision (zoom 18)
    const detailMap = L.map('detailMap', {
        zoomControl: false,
        scrollWheelZoom: false // Prevent accidental scrolling
    }).setView([{{ $place->latitude }}, {{ $place->longitude }}], 18);

    // Using Google Maps tiles
    L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps'
    }).addTo(detailMap);

    // Custom precise marker
    const icon = L.divIcon({
        html: '<div style="background-color: #3b82f6; width: 16px; height: 16px; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 15px rgba(59, 130, 246, 0.8);"></div>',
        className: 'bg-transparent border-0',
        iconSize: [16, 16],
        iconAnchor: [8, 8]
    });

    L.marker([{{ $place->latitude }}, {{ $place->longitude }}], { icon: icon }).addTo(detailMap);

    // Share functions
    function shareWhatsApp() {
        const text = `${encodeURIComponent('{{ $place->name }}')} - {{ $place->category }}\n${encodeURIComponent('{{ $place->address }}')}`;
        const url = encodeURIComponent(window.location.href);
        window.open(`https://wa.me/?text=${text}%0A${url}`, '_blank');
        if (typeof window.showToast === 'function') {
            window.showToast('Membuka WhatsApp...', 'success');
        }
    }

    function copyLink() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            if (typeof window.showToast === 'function') {
                window.showToast('Tautan berhasil disalin!', 'success');
            } else {
                alert('Tautan berhasil disalin!');
            }
        });
    }
</script>
@endpush
