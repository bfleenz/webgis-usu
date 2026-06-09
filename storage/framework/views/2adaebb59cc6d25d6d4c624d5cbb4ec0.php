<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'SacredUSU - Mapping'); ?></title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            background-color: #121212;
            color: #e0e0e0;
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Poppins', sans-serif;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #374151; border-radius: 10px; }
    </style>

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#3b82f6", // Standard blue
                        "primary-hover": "#2563eb",
                        background: "#121212",
                        surface: "#1e1e1e",
                        "surface-border": "#374151",
                        "text-primary": "#f3f4f6",
                        "text-secondary": "#9ca3af",
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="selection:bg-primary/30 <?php echo $__env->yieldContent('body_class'); ?>">

    <!-- Top Navbar -->
    <header class="fixed top-0 w-full bg-surface/80 backdrop-blur-xl border-b border-surface-border shadow-md flex justify-between items-center px-4 md:px-8 h-16 z-[1000]">
        <div class="flex items-center gap-4">
            <button id="globalSidebarToggle" class="material-symbols-outlined text-text-secondary hover:text-primary transition-colors cursor-pointer p-1">menu</button>
            <a href="<?php echo e(route('home')); ?>" class="font-heading text-xl font-bold text-primary tracking-tight">SacredUSU</a>
        </div>
        <nav class="hidden md:flex gap-8 items-center">
            <a href="<?php echo e(route('home')); ?>" class="text-text-secondary font-medium hover:text-primary transition-colors duration-300 <?php echo e(request()->routeIs('home') ? 'text-primary font-bold border-b-2 border-primary pb-1' : ''); ?>">Beranda</a>
            <a href="<?php echo e(route('map.index')); ?>" class="text-text-secondary font-medium hover:text-primary transition-colors duration-300 <?php echo e(request()->routeIs('map.*') ? 'text-primary font-bold border-b-2 border-primary pb-1' : ''); ?>">Peta Lokasi</a>
            <a href="<?php echo e(route('dashboard')); ?>" class="text-text-secondary font-medium hover:text-primary transition-colors duration-300 <?php echo e(request()->routeIs('dashboard') ? 'text-primary font-bold border-b-2 border-primary pb-1' : ''); ?>">Dashboard</a>
        </nav>
        <div class="flex items-center gap-4">
            <?php if(auth()->guard()->check()): ?>
                <div class="flex items-center space-x-2">
                    <span class="text-sm hidden md:inline-block text-text-primary"><?php echo e(Auth::user()->name); ?></span>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline m-0 p-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="material-symbols-outlined text-primary text-[28px] cursor-pointer hover:opacity-80 active:scale-95 transition-all bg-transparent border-none p-0">logout</button>
                    </form>
                </div>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="text-primary font-bold text-sm hover:underline uppercase tracking-wider">Login</a>
            <?php endif; ?>
        </div>
    </header>

    <?php echo $__env->yieldContent('content'); ?>

    <!-- Global Toast Notification -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-[9999] flex flex-col gap-3 pointer-events-none"></div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const globalSidebarToggle = document.getElementById('globalSidebarToggle');
        if(globalSidebarToggle) {
            globalSidebarToggle.addEventListener('click', () => {
                const sidebars = [document.getElementById('sidebar'), document.getElementById('sideNav')];
                sidebars.forEach(sidebar => {
                    if(sidebar) {
                        // For map sidebar which might use md:translate-x-0
                        sidebar.classList.toggle('-translate-x-full');
                        
                        // For other sidebars that might use hidden class
                        if (sidebar.classList.contains('hidden') && window.innerWidth < 1024) {
                            sidebar.classList.remove('hidden');
                            sidebar.classList.remove('-translate-x-full');
                        }
                    }
                });
            });
        }

        // Global Toast Notification Function
        window.showToast = function(message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;
            
            const toast = document.createElement('div');
            const colorClass = type === 'success' ? 'border-[#25D366]/50 text-[#25D366]' : 'border-primary/50 text-primary';
            const icon = type === 'success' ? 'check_circle' : 'info';
            
            toast.className = `flex items-center gap-3 px-5 py-3.5 rounded-xl border backdrop-blur-xl shadow-2xl transform transition-all duration-300 translate-y-10 opacity-0 bg-[#1e1e1e]/90 pointer-events-auto ${colorClass}`;
            toast.innerHTML = `
                <span class="material-symbols-outlined text-[22px]">${icon}</span>
                <span class="text-sm font-semibold text-white">${message}</span>
            `;
            
            container.appendChild(toast);
            
            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-10', 'opacity-0');
            });
            
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        };
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\AplicationLaptop\Projects\WebGIS\webgis-usu\resources\views/layouts/app.blade.php ENDPATH**/ ?>