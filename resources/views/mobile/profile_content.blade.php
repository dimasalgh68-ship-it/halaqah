<div class="px-6 pt-12 pb-24">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-white/60 text-sm">Pengaturan</h1>
            <p class="text-xl font-bold">Profil Anda</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-10 h-10 rounded-full glass flex items-center justify-center text-rose-400">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>

    <!-- User Card -->
    <div class="glass p-8 rounded-3xl text-center mb-8 relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-500/10 rounded-full blur-2xl"></div>
        <div class="w-24 h-24 rounded-full bg-emerald-500 mx-auto flex items-center justify-center text-3xl font-bold shadow-lg shadow-emerald-500/30 mb-4 border-4 border-white/10">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
        <h2 class="text-xl font-bold">{{ Auth::user()->name }}</h2>
        <p class="text-sm text-white/50 mb-4">{{ Auth::user()->email }}</p>
        
        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-white/10 rounded-full text-[10px] font-bold uppercase tracking-widest">
            <i class="fas fa-user-tie text-emerald-400"></i>
            {{ Auth::user()->hasRole('ustadz') ? 'Ustadz Pengampu' : 'Administrator' }}
        </div>
    </div>

    <!-- Stats Mini -->
    @if(Auth::user()->hasRole('ustadz') && Auth::user()->halaqah)
    <div class="bg-white/5 p-4 rounded-3xl mb-8 border border-white/5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-400">
            <i class="fas fa-mosque"></i>
        </div>
        <div>
            <p class="text-[10px] text-white/40 uppercase font-bold">Halaqah</p>
            <p class="font-bold">{{ Auth::user()->halaqah->name }}</p>
        </div>
    </div>
    @endif

    <!-- Forms (Simplified) -->
    <div class="space-y-4">
        <div class="glass p-6 rounded-3xl">
            <h3 class="font-bold mb-4 flex items-center gap-2">
                <i class="fas fa-id-card text-emerald-400"></i>
                Update Informasi
            </h3>
            <div class="mobile-form-container">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="glass p-6 rounded-3xl text-white">
            <h3 class="font-bold mb-4 flex items-center gap-2">
                <i class="fas fa-key text-amber-400"></i>
                Ganti Kata Sandi
            </h3>
            <div class="mobile-form-container">
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>
</div>

<style>
    /* Adjust Breeze default layout for mobile glassmorphism */
    .mobile-form-container label { color: rgba(255,255,255,0.6) !important; font-size: 11px !important; text-transform: uppercase !important; font-weight: bold !important; }
    .mobile-form-container input { background: rgba(255,255,255,0.05) !important; border: 1px solid rgba(255,255,255,0.1) !important; border-radius: 12px !important; color: white !important; margin-top: 4px !important; }
    .mobile-form-container button { width: 100% !important; background: #10b981 !important; border-radius: 12px !important; padding: 12px !important; font-weight: bold !important; margin-top: 1rem !important; }
    .mobile-form-container .text-gray-600 { color: rgba(255,255,255,0.4) !important; font-size: 0.8rem !important; }
</style>
