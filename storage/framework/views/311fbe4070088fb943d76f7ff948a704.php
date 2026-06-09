<?php $__env->startSection('title', 'Login Admin - SacredUSU'); ?>

<?php $__env->startSection('content'); ?>
<main class="min-h-screen flex items-center justify-center py-20 px-4 md:px-8">
    <div class="w-full max-w-md">
        <!-- Logo / Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary/10 rounded-2xl mx-auto flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-primary text-4xl">map</span>
            </div>
            <h1 class="font-heading text-2xl font-bold text-white mb-2">Login Admin</h1>
            <p class="text-gray-400 text-sm">Masuk untuk mengelola data tempat ibadah</p>
        </div>

        <!-- Form Card -->
        <div class="bg-surface border border-surface-border rounded-2xl p-6 md:p-8 shadow-xl">
            <?php if($errors->any()): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-xl mb-6">
                <ul class="list-disc list-inside text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>

            <form action="<?php echo e(route('login')); ?>" method="POST" class="space-y-6">
                <?php echo csrf_field(); ?>
                
                <div class="space-y-2">
                    <label for="email" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Email</label>
                    <div class="relative focus-within:ring-1 focus-within:ring-primary rounded-xl transition-all">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">mail</span>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="<?php echo e(old('email')); ?>"
                               required 
                               class="w-full bg-background border border-surface-border rounded-xl pl-12 pr-4 py-3 text-white focus:outline-none focus:border-primary transition-colors"
                               placeholder="admin@webgisusu.com">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="password" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Password</label>
                    <div class="relative focus-within:ring-1 focus-within:ring-primary rounded-xl transition-all">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">lock</span>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required 
                               class="w-full bg-background border border-surface-border rounded-xl pl-12 pr-4 py-3 text-white focus:outline-none focus:border-primary transition-colors"
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="remember" 
                               name="remember" 
                               class="h-4 w-4 rounded border-surface-border bg-background text-primary focus:ring-primary focus:ring-offset-background">
                        <label for="remember" class="ml-2 block text-sm text-gray-400">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full bg-primary text-white font-semibold py-3 px-4 rounded-xl hover:bg-primary-hover shadow-lg transition-all active:scale-95 flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">login</span>
                    Masuk
                </button>
            </form>

            <!-- Demo Credentials (For Development/Testing) -->
            <div class="mt-8 pt-6 border-t border-surface-border">
                <p class="text-xs text-gray-400 font-semibold mb-3 uppercase tracking-wider">Demo Credentials</p>
                <div class="bg-background rounded-xl p-4 border border-surface-border space-y-2">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-400">Email:</span>
                        <span class="text-white font-mono bg-surface px-2 py-1 rounded">admin@webgisusu.com</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-400">Password:</span>
                        <span class="text-white font-mono bg-surface px-2 py-1 rounded">admin123</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\AplicationLaptop\Projects\WebGIS\webgis-usu\resources\views/auth/login.blade.php ENDPATH**/ ?>