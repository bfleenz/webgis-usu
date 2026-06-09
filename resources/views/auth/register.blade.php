@extends('layouts.app')

@section('title', 'Register Admin - SacredUSU')

@section('content')
<main class="min-h-screen flex items-center justify-center py-20 px-4 md:px-8">
    <div class="w-full max-w-md">
        <!-- Logo / Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary/10 rounded-2xl mx-auto flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-primary text-4xl">person_add</span>
            </div>
            <h1 class="font-heading text-2xl font-bold text-white mb-2">Register Admin</h1>
            <p class="text-gray-400 text-sm">Daftarkan akun admin baru untuk mengelola sistem</p>
        </div>

        <!-- Form Card -->
        <div class="bg-surface border border-surface-border rounded-2xl p-6 md:p-8 shadow-xl">
            @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-xl mb-6">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="space-y-2">
                    <label for="name" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Nama Lengkap</label>
                    <div class="relative focus-within:ring-1 focus-within:ring-primary rounded-xl transition-all">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">person</span>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               required 
                               class="w-full bg-background border border-surface-border rounded-xl pl-12 pr-4 py-3 text-white focus:outline-none focus:border-primary transition-colors"
                               placeholder="Nama Admin">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="email" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Email</label>
                    <div class="relative focus-within:ring-1 focus-within:ring-primary rounded-xl transition-all">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">mail</span>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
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

                <div class="space-y-2">
                    <label for="password_confirmation" class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Konfirmasi Password</label>
                    <div class="relative focus-within:ring-1 focus-within:ring-primary rounded-xl transition-all">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">lock_reset</span>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               required 
                               class="w-full bg-background border border-surface-border rounded-xl pl-12 pr-4 py-3 text-white focus:outline-none focus:border-primary transition-colors"
                               placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="w-full bg-primary text-white font-semibold py-3 px-4 rounded-xl hover:bg-primary-hover shadow-lg transition-all active:scale-95 flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">person_add</span>
                    Daftar Akun
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-400">Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-primary hover:text-primary-hover font-semibold transition-colors">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</main>
@endsection
