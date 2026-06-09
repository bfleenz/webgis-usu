<?php $__env->startSection('title', 'Data Tempat Ibadah - SacredUSU'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .card-panel {
        background: #1e1e1e;
        border: 1px solid #374151;
        border-radius: 1rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<main class="pt-24 px-4 md:px-8 pb-16 min-h-screen max-w-7xl mx-auto">
    <!-- Back Button -->
    <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center gap-2 text-gray-400 hover:text-primary transition-colors mb-6 group">
        <span class="material-symbols-outlined text-[20px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
        <span class="text-sm font-medium">Kembali ke Dashboard</span>
    </a>

    <!-- Page Header -->
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="font-heading text-2xl md:text-3xl font-bold text-white mb-2 flex items-center gap-3">
                <span class="material-symbols-outlined text-primary text-3xl">database</span>
                Data Tempat Ibadah
            </h1>
            <p class="text-gray-400 text-sm md:text-base">Kelola seluruh data tempat ibadah di sekitar USU.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="<?php echo e(route('worship_places.create')); ?>" class="flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-hover shadow-lg transition-all active:scale-95">
                <span class="material-symbols-outlined text-[20px]">add</span>
                Tambah Data
            </a>
        </div>
    </div>

    <!-- Success Message -->
    <?php if(session('success')): ?>
    <div class="mb-6 bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-xl flex items-center gap-3">
        <span class="material-symbols-outlined">check_circle</span>
        <span class="text-sm font-medium"><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>

    <!-- Data Table Card -->
    <div class="card-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-border/30 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Tempat Ibadah</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Alamat</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    <?php $__empty_1 = true; $__currentLoopData = $places; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $place): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-surface-border/20 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-surface-border overflow-hidden flex-shrink-0">
                                    <?php
                                        $fallbackPhoto = 'https://images.unsplash.com/photo-1548013146-72479768bada?q=80&w=100&auto=format&fit=crop';
                                        if ($place->category == 'Gereja') {
                                            $fallbackPhoto = 'https://images.unsplash.com/photo-1437603568260-1950d3ca6eab?q=80&w=100&auto=format&fit=crop';
                                        } elseif (in_array($place->category, ['Vihara', 'Klenteng'])) {
                                            $fallbackPhoto = 'https://images.unsplash.com/photo-1548625361-9c6a1e355c27?q=80&w=100&auto=format&fit=crop';
                                        } elseif ($place->category == 'Pura') {
                                            $fallbackPhoto = 'https://images.unsplash.com/photo-1534444557997-60e0a5da3597?q=80&w=100&auto=format&fit=crop';
                                        }
                                    ?>
                                    <img src="<?php echo e($place->photo ? asset('storage/' . $place->photo) : $fallbackPhoto); ?>" class="w-full h-full object-cover" alt="<?php echo e($place->name); ?>" onerror="this.src='<?php echo e($fallbackPhoto); ?>'">
                                </div>
                                <div>
                                    <div class="font-semibold text-white"><?php echo e($place->name); ?></div>
                                    <div class="text-xs text-gray-500 flex items-center gap-1 mt-0.5">
                                        <span class="material-symbols-outlined text-[14px]">person</span>
                                        <?php echo e($place->creator->name ?? 'System'); ?>

                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($place->category == 'Masjid'): ?>
                                <span class="px-2 py-1 rounded bg-blue-500/20 text-blue-400 text-xs font-semibold uppercase tracking-wider"><?php echo e($place->category); ?></span>
                            <?php elseif($place->category == 'Gereja'): ?>
                                <span class="px-2 py-1 rounded bg-purple-500/20 text-purple-400 text-xs font-semibold uppercase tracking-wider"><?php echo e($place->category); ?></span>
                            <?php elseif(in_array($place->category, ['Vihara', 'Klenteng'])): ?>
                                <span class="px-2 py-1 rounded bg-orange-500/20 text-orange-400 text-xs font-semibold uppercase tracking-wider"><?php echo e($place->category); ?></span>
                            <?php elseif($place->category == 'Pura'): ?>
                                <span class="px-2 py-1 rounded bg-red-500/20 text-red-400 text-xs font-semibold uppercase tracking-wider"><?php echo e($place->category); ?></span>
                            <?php else: ?>
                                <span class="px-2 py-1 rounded bg-primary/20 text-primary text-xs font-semibold uppercase tracking-wider"><?php echo e($place->category); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-400 max-w-[200px] truncate" title="<?php echo e($place->address); ?>">
                                <?php echo e($place->address); ?>

                            </div>
                            <div class="text-xs text-gray-500 mt-1 font-mono">
                                <?php echo e(number_format($place->latitude, 5)); ?>, <?php echo e(number_format($place->longitude, 5)); ?>

                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php if($place->is_active): ?>
                                <span class="flex items-center gap-1.5 text-green-400 text-sm">
                                    <span class="w-2 h-2 rounded-full bg-green-400"></span>
                                    Aktif
                                </span>
                            <?php else: ?>
                                <span class="flex items-center gap-1.5 text-red-400 text-sm">
                                    <span class="w-2 h-2 rounded-full bg-red-400"></span>
                                    Nonaktif
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="<?php echo e(route('map.show', $place->id)); ?>" class="p-2 text-gray-400 hover:text-green-400 transition-colors bg-surface-border/50 rounded-lg" title="Lihat di Peta">
                                    <span class="material-symbols-outlined text-[18px]">visibility</span>
                                </a>
                                <a href="<?php echo e(route('worship_places.edit', $place->id)); ?>" class="p-2 text-gray-400 hover:text-primary transition-colors bg-surface-border/50 rounded-lg" title="Edit Data">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                                <form action="<?php echo e(route('worship_places.destroy', $place->id)); ?>" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus <?php echo e($place->name); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-400 transition-colors bg-surface-border/50 rounded-lg" title="Hapus Data">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <span class="material-symbols-outlined text-gray-500 text-5xl mb-3 block">inbox</span>
                            <p class="text-gray-400 text-base mb-4">Belum ada data tempat ibadah</p>
                            <a href="<?php echo e(route('worship_places.create')); ?>" class="inline-flex items-center gap-2 text-primary hover:text-primary-hover font-medium">
                                <span class="material-symbols-outlined text-[18px]">add</span>
                                Tambah Data Pertama
                            </a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($places->hasPages()): ?>
        <div class="p-6 border-t border-surface-border bg-surface-border/10">
            <?php echo e($places->links()); ?>

        </div>
        <?php endif; ?>
    </div>

    <!-- Summary -->
    <div class="mt-6 flex flex-col md:flex-row justify-between items-center text-sm text-gray-400 gap-4">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">info</span>
            Menampilkan <?php echo e($places->count()); ?> dari <?php echo e($places->total()); ?> data
        </div>
        <div>
            Halaman <?php echo e($places->currentPage()); ?> dari <?php echo e($places->lastPage()); ?>

        </div>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\AplicationLaptop\Projects\WebGIS\webgis-usu\resources\views/worship_places/index.blade.php ENDPATH**/ ?>