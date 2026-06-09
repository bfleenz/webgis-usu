<?php $__env->startSection('title', 'Edit Tempat Ibadah - SacredUSU'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .card-panel {
        background: #1e1e1e;
        border: 1px solid #374151;
        border-radius: 1rem;
    }
    #mapPicker {
        height: 400px;
        cursor: crosshair;
        border-radius: 0.75rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<main class="pt-24 px-4 md:px-8 pb-16 min-h-screen max-w-4xl mx-auto">
    <!-- Back Button -->
    <a href="<?php echo e(route('worship_places.index')); ?>" class="inline-flex items-center gap-2 text-gray-400 hover:text-primary transition-colors mb-6 group">
        <span class="material-symbols-outlined text-[20px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
        <span class="text-sm font-medium">Kembali ke Data Lokasi</span>
    </a>

    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="font-heading text-2xl md:text-3xl font-bold text-white mb-2 flex items-center gap-3">
            <span class="material-symbols-outlined text-primary text-3xl">edit_document</span>
            Edit Tempat Ibadah
        </h1>
        <p class="text-gray-400 text-sm md:text-base">Perbarui data informasi dan lokasi untuk <strong><?php echo e($worshipPlace->name); ?></strong>.</p>
    </div>

    <!-- Form -->
    <div class="card-panel overflow-hidden">
        <form action="<?php echo e(route('worship_places.update', $worshipPlace->id)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <div class="p-6 md:p-8 space-y-8">
                <!-- Basic Information -->
                <div>
                    <h3 class="text-lg font-heading font-bold text-white mb-6 flex items-center gap-2 pb-2 border-b border-surface-border">
                        <span class="material-symbols-outlined text-primary">info</span>
                        Informasi Dasar
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div class="md:col-span-2 space-y-2">
                            <label for="name" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">
                                Nama Tempat Ibadah <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   value="<?php echo e(old('name', $worshipPlace->name)); ?>"
                                   required
                                   class="w-full bg-background border border-surface-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary transition-colors <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-500 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Category -->
                        <div class="space-y-2">
                            <label for="category" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select name="category" 
                                        id="category" 
                                        required
                                        class="w-full bg-background border border-surface-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary transition-colors appearance-none <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="">Pilih Kategori</option>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($cat); ?>" <?php echo e(old('category', $worshipPlace->category) == $cat ? 'selected' : ''); ?>>
                                            <?php echo e($cat); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">expand_more</span>
                            </div>
                            <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-500 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Status -->
                        <div class="space-y-2">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">
                                Status
                            </label>
                            <div class="flex items-center h-[50px] bg-background border border-surface-border rounded-xl px-4">
                                <input type="checkbox" 
                                       name="is_active" 
                                       id="is_active" 
                                       <?php echo e(old('is_active', $worshipPlace->is_active) ? 'checked' : ''); ?>

                                       class="h-5 w-5 bg-background border-surface-border rounded text-primary focus:ring-primary focus:ring-offset-background cursor-pointer">
                                <label for="is_active" class="ml-3 text-sm text-gray-300 font-medium cursor-pointer">
                                    Lokasi Aktif
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="space-y-2">
                    <label for="address" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea name="address" 
                              id="address" 
                              rows="3" 
                              required
                              class="w-full bg-background border border-surface-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary transition-colors <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('address', $worshipPlace->address)); ?></textarea>
                    <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-xs text-red-500 mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Coordinates -->
                <div>
                    <h3 class="text-lg font-heading font-bold text-white mb-6 flex items-center gap-2 pb-2 border-b border-surface-border">
                        <span class="material-symbols-outlined text-primary">location_on</span>
                        Koordinat Lokasi
                    </h3>
                    
                    <div class="mb-4 bg-primary/10 border border-primary/20 rounded-xl p-4 flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-0.5">touch_app</span>
                        <p class="text-sm text-gray-300">
                            Klik atau geser titik pada peta untuk mengubah lokasi, atau edit koordinat secara manual.
                        </p>
                    </div>

                    <div id="mapPicker" class="mb-6 border border-surface-border"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Latitude -->
                        <div class="space-y-2">
                            <label for="latitude" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">
                                Latitude <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   name="latitude" 
                                   id="latitude" 
                                   step="0.00000001" 
                                   value="<?php echo e(old('latitude', $worshipPlace->latitude)); ?>"
                                   required
                                   class="w-full bg-background border border-surface-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary transition-colors font-mono <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-500 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Longitude -->
                        <div class="space-y-2">
                            <label for="longitude" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">
                                Longitude <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   name="longitude" 
                                   id="longitude" 
                                   step="0.00000001" 
                                   value="<?php echo e(old('longitude', $worshipPlace->longitude)); ?>"
                                   required
                                   class="w-full bg-background border border-surface-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary transition-colors font-mono <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-500 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div>
                    <h3 class="text-lg font-heading font-bold text-white mb-6 flex items-center gap-2 pb-2 border-b border-surface-border">
                        <span class="material-symbols-outlined text-primary">description</span>
                        Informasi Tambahan
                    </h3>
                    
                    <div class="space-y-6">
                        <!-- Description -->
                        <div class="space-y-2">
                            <label for="description" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">
                                Deskripsi
                            </label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="4"
                                      class="w-full bg-background border border-surface-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary transition-colors"><?php echo e(old('description', $worshipPlace->description)); ?></textarea>
                        </div>

                        <!-- Contact & Operational Hours -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="contact" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">
                                    Kontak (Telepon/WA)
                                </label>
                                <input type="text" 
                                       name="contact" 
                                       id="contact" 
                                       value="<?php echo e(old('contact', $worshipPlace->contact)); ?>"
                                       class="w-full bg-background border border-surface-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary transition-colors"
                                       placeholder="Contoh: 061-8213737">
                            </div>

                            <div class="space-y-2">
                                <label for="operational_hours" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">
                                    Jam Operasional
                                </label>
                                <input type="text" 
                                       name="operational_hours" 
                                       id="operational_hours" 
                                       value="<?php echo e(old('operational_hours', $worshipPlace->operational_hours)); ?>"
                                       class="w-full bg-background border border-surface-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary transition-colors"
                                       placeholder="Contoh: Setiap hari, 05.00-22.00">
                            </div>
                        </div>

                        <!-- Photo -->
                        <div class="space-y-4">
                            <label for="photo" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">
                                Foto Lokasi
                            </label>
                            
                            <?php if($worshipPlace->photo): ?>
                            <div class="bg-background border border-surface-border p-4 rounded-xl inline-block mb-2">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-3">Foto Saat Ini</p>
                                <img src="<?php echo e(asset('storage/' . $worshipPlace->photo)); ?>" 
                                     alt="<?php echo e($worshipPlace->name); ?>" 
                                     class="max-w-xs h-40 object-cover rounded-lg shadow"
                                     onerror="this.src='https://images.unsplash.com/photo-1548013146-72479768bada?q=80&w=300&auto=format&fit=crop'">
                            </div>
                            <?php endif; ?>
                            
                            <input type="file" 
                                   name="photo" 
                                   id="photo" 
                                   accept="image/*"
                                   class="w-full bg-background border border-surface-border rounded-xl px-4 py-3 text-gray-300 focus:outline-none focus:border-primary transition-colors file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-surface-border file:text-white hover:file:bg-surface"
                                   onchange="previewImage(event)">
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Maks: 2MB). Kosongkan jika tidak ingin mengubah foto.</p>
                            
                            <div id="imagePreview" class="mt-4 hidden bg-background border border-surface-border p-4 rounded-xl inline-block">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-3">Preview Foto Baru</p>
                                <img id="preview" src="" alt="Preview" class="max-w-xs h-40 object-cover rounded-lg shadow">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="bg-surface-border/20 px-6 py-4 flex flex-col-reverse md:flex-row justify-end gap-3 border-t border-surface-border">
                <a href="<?php echo e(route('worship_places.index')); ?>" 
                   class="px-6 py-3 border border-surface-border rounded-xl text-gray-300 font-semibold hover:bg-surface-border transition-all text-center">
                    Batal
                </a>
                <button type="submit" 
                        class="px-8 py-3 bg-primary hover:bg-primary-hover text-white font-semibold rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">update</span>
                    Update Data
                </button>
            </div>
        </form>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let map, marker;
    const currentLat = <?php echo e($worshipPlace->latitude); ?>;
    const currentLng = <?php echo e($worshipPlace->longitude); ?>;

    // Initialize map
    map = L.map('mapPicker', {
        zoomControl: true
    }).setView([currentLat, currentLng], 16);

    // Using Google Maps tiles
    L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps'
    }).addTo(map);

    // Simple custom dot for the marker to match theme
    const icon = L.divIcon({
        html: '<div style="background-color: #3b82f6; width: 16px; height: 16px; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 10px rgba(0,0,0,0.5);"></div>',
        className: 'bg-transparent border-0',
        iconSize: [16, 16],
        iconAnchor: [8, 8]
    });

    // Add existing marker
    marker = L.marker([currentLat, currentLng], { draggable: true, icon: icon }).addTo(map);
    
    marker.on('dragend', function(e) {
        const pos = e.target.getLatLng();
        document.getElementById('latitude').value = pos.lat;
        document.getElementById('longitude').value = pos.lng;
    });

    // Add click event to map
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
        
        updateMarker(lat, lng);
    });

    // Update marker on manual input
    document.getElementById('latitude').addEventListener('change', updateMarkerFromInput);
    document.getElementById('longitude').addEventListener('change', updateMarkerFromInput);

    function updateMarker(lat, lng) {
        marker.setLatLng([lat, lng]);
        map.setView([lat, lng], map.getZoom());
    }

    function updateMarkerFromInput() {
        const lat = parseFloat(document.getElementById('latitude').value);
        const lng = parseFloat(document.getElementById('longitude').value);
        
        if (!isNaN(lat) && !isNaN(lng)) {
            updateMarker(lat, lng);
        }
    }

    // Image preview
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\AplicationLaptop\Projects\WebGIS\webgis-usu\resources\views/worship_places/edit.blade.php ENDPATH**/ ?>