@extends('layouts.app')

@section('title', 'Admin Dashboard - SacredUSU')

@push('styles')
<style>
    .card-panel {
        background: #1e1e1e;
        border: 1px solid #374151;
        border-radius: 1rem;
    }
</style>
@endpush

@section('content')
<!-- SideNavBar -->
<aside class="fixed left-0 top-16 h-[calc(100vh-64px)] w-64 bg-surface border-r border-surface-border shadow-xl flex flex-col p-4 gap-4 hidden lg:flex z-[900]" id="sideNav">
    <div class="mb-4">
        <h2 class="font-heading text-lg font-bold text-primary">Menu Admin</h2>
        <p class="text-gray-400 text-sm">Manajemen WebGIS</p>
    </div>
    <nav class="flex flex-col gap-2">
        <a href="{{ route('home') }}" class="flex items-center gap-3 p-3 text-gray-400 hover:bg-surface-border rounded-xl cursor-pointer transition-all md:hidden">
            <span class="material-symbols-outlined text-[20px]">home</span>
            <span class="text-sm">Beranda</span>
        </a>
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-3 {{ request()->routeIs('dashboard') ? 'bg-primary/20 text-primary font-bold rounded-xl' : 'text-gray-400 hover:bg-surface-border rounded-xl' }} cursor-pointer transition-all">
            <span class="material-symbols-outlined text-[20px]">dashboard</span>
            <span class="text-sm">Dashboard</span>
        </a>
        <a href="{{ route('worship_places.index') }}" class="flex items-center gap-3 p-3 {{ request()->routeIs('worship_places.*') ? 'bg-primary/20 text-primary font-bold rounded-xl' : 'text-gray-400 hover:bg-surface-border rounded-xl' }} cursor-pointer transition-all">
            <span class="material-symbols-outlined text-[20px]">database</span>
            <span class="text-sm">Data Lokasi</span>
        </a>
        <a href="{{ route('map.index') }}" class="flex items-center gap-3 p-3 text-gray-400 hover:bg-surface-border rounded-xl cursor-pointer transition-all">
            <span class="material-symbols-outlined text-[20px]">map</span>
            <span class="text-sm">Lihat Peta</span>
        </a>
    </nav>
</aside>

<!-- Main Content Canvas -->
<main class="lg:ml-64 pt-24 px-4 md:px-8 pb-16 min-h-screen">
    <!-- Header & FAB Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div>
            <h1 class="font-heading text-2xl md:text-3xl font-bold text-white mb-2">Panel Administrasi</h1>
            <p class="text-gray-400 text-sm md:text-base">Kelola database tempat ibadah dan pantau statistik sebaran lokasi di lingkungan USU.</p>
        </div>
        <!-- Button triggers modal as requested -->
        <button onclick="toggleModal(true)" class="flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-hover shadow-lg transition-all active:scale-95">
            <span class="material-symbols-outlined text-[20px]">add_location</span>
            Tambah Lokasi
        </button>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        <div class="card-panel p-6 flex items-center gap-5">
            <div class="w-14 h-14 rounded-full bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                <span class="material-symbols-outlined text-3xl">place</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Total Tempat Ibadah</p>
                <p class="text-3xl font-bold text-white">{{ $totalPlaces }}</p>
            </div>
        </div>
        <div class="card-panel p-6 flex items-center gap-5">
            <div class="w-14 h-14 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-500 flex-shrink-0">
                <span class="material-symbols-outlined text-3xl">mosque</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Masjid</p>
                <p class="text-3xl font-bold text-white">{{ $statistics['Masjid'] ?? 0 }}</p>
            </div>
        </div>
        <div class="card-panel p-6 flex items-center gap-5">
            <div class="w-14 h-14 rounded-full bg-purple-500/10 flex items-center justify-center text-purple-500 flex-shrink-0">
                <span class="material-symbols-outlined text-3xl">church</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Gereja</p>
                <p class="text-3xl font-bold text-white">{{ $statistics['Gereja'] ?? 0 }}</p>
            </div>
        </div>
        <div class="card-panel p-6 flex items-center gap-5">
            <div class="w-14 h-14 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-500 flex-shrink-0">
                <span class="material-symbols-outlined text-3xl">temple_buddhist</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Vihara/Klenteng</p>
                <p class="text-3xl font-bold text-white">{{ ($statistics['Vihara'] ?? 0) + ($statistics['Klenteng'] ?? 0) }}</p>
            </div>
        </div>
        <div class="card-panel p-6 flex items-center gap-5">
            <div class="w-14 h-14 rounded-full bg-red-500/10 flex items-center justify-center text-red-500 flex-shrink-0">
                <span class="material-symbols-outlined text-3xl">temple_hindu</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Pura/Kuil</p>
                <p class="text-3xl font-bold text-white">{{ $statistics['Pura'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Data Management Section -->
    <div class="card-panel overflow-hidden mb-10">
        <!-- Table Header / Filters -->
        <div class="p-6 border-b border-surface-border flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="relative w-full md:w-96 focus-within:ring-1 focus-within:ring-primary rounded-xl transition-all">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">search</span>
                <input class="w-full bg-background border border-surface-border rounded-xl pl-10 pr-4 py-2.5 text-white focus:outline-none focus:border-primary" placeholder="Cari nama lokasi atau wilayah..." type="text"/>
            </div>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <button class="flex items-center gap-2 px-4 py-2.5 bg-surface-border/50 rounded-lg text-sm font-medium text-gray-300 hover:text-white hover:bg-surface-border transition-all">
                    <span class="material-symbols-outlined text-[18px]">tune</span>
                    Filter
                </button>
                <a href="{{ route('worship_places.export') }}" class="flex items-center gap-2 px-4 py-2.5 bg-surface-border/50 rounded-lg text-sm font-medium text-gray-300 hover:text-white hover:bg-surface-border transition-all">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    Export
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-border/30 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Nama Tempat Ibadah</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Alamat</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($recentPlaces as $place)
                    <tr class="hover:bg-surface-border/20 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @php
                                    $fallbackPhoto = 'https://images.unsplash.com/photo-1548013146-72479768bada?q=80&w=100&auto=format&fit=crop';
                                    if ($place->category == 'Gereja') {
                                        $fallbackPhoto = 'https://images.unsplash.com/photo-1437603568260-1950d3ca6eab?q=80&w=100&auto=format&fit=crop';
                                    } elseif (in_array($place->category, ['Vihara', 'Klenteng'])) {
                                        $fallbackPhoto = 'https://images.unsplash.com/photo-1548625361-9c6a1e355c27?q=80&w=100&auto=format&fit=crop';
                                    } elseif ($place->category == 'Pura') {
                                        $fallbackPhoto = 'https://images.unsplash.com/photo-1534444557997-60e0a5da3597?q=80&w=100&auto=format&fit=crop';
                                    }
                                @endphp
                                <div class="w-10 h-10 rounded-lg bg-surface-border overflow-hidden flex-shrink-0 border border-surface-border">
                                    <img src="{{ $place->photo ? asset('storage/' . $place->photo) : $fallbackPhoto }}" class="w-full h-full object-cover" alt="{{ $place->name }}" />
                                </div>
                                <span class="font-semibold text-white">{{ $place->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($place->category == 'Masjid')
                                <span class="px-2 py-1 rounded bg-blue-500/20 text-blue-400 text-xs font-semibold uppercase tracking-wider">{{ $place->category }}</span>
                            @elseif($place->category == 'Gereja')
                                <span class="px-2 py-1 rounded bg-purple-500/20 text-purple-400 text-xs font-semibold uppercase tracking-wider">{{ $place->category }}</span>
                            @elseif(in_array($place->category, ['Vihara', 'Klenteng']))
                                <span class="px-2 py-1 rounded bg-orange-500/20 text-orange-400 text-xs font-semibold uppercase tracking-wider">{{ $place->category }}</span>
                            @elseif($place->category == 'Pura')
                                <span class="px-2 py-1 rounded bg-red-500/20 text-red-400 text-xs font-semibold uppercase tracking-wider">{{ $place->category }}</span>
                            @else
                                <span class="px-2 py-1 rounded bg-primary/20 text-primary text-xs font-semibold uppercase tracking-wider">{{ $place->category }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-400 text-sm max-w-[200px] truncate">{{ $place->address }}</td>
                        <td class="px-6 py-4">
                            @if($place->is_active)
                                <span class="flex items-center gap-1.5 text-green-400 text-sm">
                                    <span class="w-2 h-2 rounded-full bg-green-400"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="flex items-center gap-1.5 text-red-400 text-sm">
                                    <span class="w-2 h-2 rounded-full bg-red-400"></span>
                                    Non-Aktif
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('worship_places.edit', $place->id) }}" class="p-2 text-gray-400 hover:text-primary transition-colors bg-surface-border/50 rounded-lg">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                                <form action="{{ route('worship_places.destroy', $place->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-400 transition-colors bg-surface-border/50 rounded-lg">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada data lokasi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Mockup -->
        <div class="p-6 border-t border-surface-border flex flex-col md:flex-row justify-between items-center text-gray-400 gap-4">
            <p class="text-sm">Menampilkan {{ count($recentPlaces) }} lokasi terbaru</p>
            <div class="flex gap-2">
                <a href="{{ route('worship_places.index') }}" class="px-4 py-2 rounded-lg border border-surface-border hover:bg-surface-border transition-all text-sm font-medium">Lihat Semua Data</a>
            </div>
        </div>
    </div>
    
    <!-- Recent Activities Section -->
    <div class="card-panel overflow-hidden">
        <div class="p-6 border-b border-surface-border">
            <h3 class="font-heading text-lg font-bold text-white">Aktivitas Sistem</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-border/30 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Aksi</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4 text-right">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($recentActivities as $activity)
                    <tr class="hover:bg-surface-border/20 transition-colors">
                        <td class="px-6 py-4 text-white font-medium">{{ $activity->user->name ?? 'System' }}</td>
                        <td class="px-6 py-4">
                            @if($activity->action == 'create')
                                <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-semibold rounded">Tambah</span>
                            @elseif($activity->action == 'update')
                                <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-semibold rounded">Update</span>
                            @elseif($activity->action == 'delete')
                                <span class="px-2 py-1 bg-red-500/20 text-red-400 text-xs font-semibold rounded">Hapus</span>
                            @else
                                <span class="px-2 py-1 bg-gray-500/20 text-gray-400 text-xs font-semibold rounded">{{ ucfirst($activity->action) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-400 text-sm">{{ $activity->description }}</td>
                        <td class="px-6 py-4 text-gray-400 text-sm text-right whitespace-nowrap">{{ $activity->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada aktivitas tercatat</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Add Location Modal -->
<div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-300" id="add-modal">
    <div class="card-panel w-full max-w-2xl rounded-2xl overflow-hidden transform scale-95 transition-transform duration-300">
        <div class="p-6 md:p-8 border-b border-surface-border flex justify-between items-center bg-surface">
            <h3 class="font-heading text-xl font-bold text-white">Daftarkan Lokasi Baru</h3>
            <button class="material-symbols-outlined text-gray-400 hover:text-white transition-colors" onclick="toggleModal(false)">close</button>
        </div>
        
        <!-- Redirects to real create form to handle actual DB logic and files correctly -->
        <div class="p-6 md:p-8 space-y-6">
            <p class="text-gray-300">Untuk mendaftarkan tempat ibadah baru dengan foto dan koordinat presisi, silakan gunakan halaman form khusus kami.</p>
            <div class="flex justify-end gap-4 pt-4">
                <button class="px-6 py-3 rounded-lg border border-surface-border text-gray-300 font-semibold hover:bg-surface-border transition-all" onclick="toggleModal(false)" type="button">Batal</button>
                <a href="{{ route('worship_places.create') }}" class="px-8 py-3 rounded-lg bg-primary text-white font-semibold hover:bg-primary-hover transition-all">Lanjut ke Form Lengkap</a>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function toggleModal(show) {
        const modal = document.getElementById('add-modal');
        const panel = modal.querySelector('.card-panel');
        if (show) {
            modal.classList.remove('opacity-0', 'pointer-events-none');
            panel.classList.remove('scale-95');
            panel.classList.add('scale-100');
        } else {
            modal.classList.add('opacity-0', 'pointer-events-none');
            panel.classList.remove('scale-100');
            panel.classList.add('scale-95');
        }
    }
</script>
@endpush
