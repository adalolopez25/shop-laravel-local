<x-templates.layout>
    <div class="relative min-h-screen flex items-center justify-center overflow-hidden bg-[#020617]">

        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] border border-blue-500/10 rounded-full animate-[pulse_8s_infinite] pointer-events-none"></div>

        <div class="relative z-10 flex flex-col items-center text-center px-6 py-20 max-w-5xl"
             data-aos="fade-up"
             data-aos-duration="1200">

            <div class="inline-flex items-center gap-2 px-4 py-2 mb-8 text-[10px] font-black tracking-[0.4em] text-blue-400 uppercase bg-blue-500/5 border border-blue-500/20 rounded-full backdrop-blur-md">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                </span>
                Sistema de Inventario v2.0
            </div>

            <h1 class="text-6xl md:text-8xl font-black mb-8 leading-[0.9] tracking-tighter text-white uppercase italic">
                Gestiona tus <br>
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 via-cyan-400 to-emerald-400 filter drop-shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                    Productos
                </span>
            </h1>

            <p class="text-slate-400 text-lg md:text-xl max-w-2xl mb-12 font-medium leading-relaxed italic">
                La plataforma de control operativo más rápida. <br class="hidden md:block">
                Optimiza tu stock con tecnología <span class="text-blue-400 font-bold">TechStore Pro</span>.
            </p>

            <div class="flex flex-col sm:flex-row gap-6 items-center">
                @auth
                    <a href="{{ route('dashboard') }}" class="group relative px-12 py-5 overflow-hidden rounded-2xl bg-slate-900/50 border border-slate-700/50 backdrop-blur-xl transition-all hover:border-blue-500/50">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <span class="relative z-10 text-xs font-black tracking-[0.2em] text-white uppercase">Ir al Dashboard</span>
                    </a>

                    <a href="{{ route('products.index') }}" class="group relative px-12 py-5 overflow-hidden rounded-2xl bg-emerald-500 transition-all hover:bg-emerald-400 shadow-[0_0_30px_rgba(16,185,129,0.3)] hover:scale-105 active:scale-95">
                        <span class="relative z-10 text-xs font-black tracking-[0.2em] text-slate-950 uppercase">Ver Productos</span>
                    </a>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="group relative px-12 py-5 overflow-hidden rounded-2xl bg-blue-600 transition-all hover:bg-blue-500 shadow-[0_0_30px_rgba(37,99,235,0.3)] hover:scale-105 active:scale-95">
                        <span class="relative z-10 text-xs font-black tracking-[0.2em] text-white uppercase italic">Start System</span>
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-12 py-5 rounded-2xl border border-slate-700 text-xs font-black tracking-[0.2em] text-slate-400 uppercase hover:bg-white/5 hover:text-white transition-all italic">
                            Register Access
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</x-templates.layout>
