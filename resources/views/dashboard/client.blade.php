<div class="flex flex-col lg:flex-row gap-8" data-aos="fade-up">

    <aside class="w-full lg:w-80 space-y-6">
        <div class="bg-slate-900/60 border border-slate-800/50 rounded-[2.5rem] p-6 backdrop-blur-xl relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-32 h-32 bg-blue-600/5 rounded-full blur-2xl"></div>

            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="relative mb-4">
                    <img src="{{ auth()->user()->profile_photo_url }}"
                         class="w-24 h-24 rounded-[2rem] border-2 border-blue-500/30 p-1 object-cover group-hover:border-blue-500/60 transition-all shadow-[0_0_20px_rgba(59,130,246,0.2)]"
                         alt="{{ auth()->user()->name }}">
                    <div class="absolute bottom-1 right-1 w-4 h-4 bg-emerald-500 border-2 border-slate-900 rounded-full animate-pulse"></div>
                </div>

                <p class="text-[9px] font-black tracking-[0.3em] text-blue-500 uppercase mb-1">Status: Online</p>
                <h3 class="text-xl font-black text-white italic uppercase tracking-tighter leading-none mb-2">
                    {{ auth()->user()->name }}
                </h3>
                <span class="px-3 py-1 bg-slate-800/50 rounded-lg text-[10px] font-bold text-slate-400 border border-slate-700 uppercase">
                    Cliente VIP
                </span>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-800/50 grid grid-cols-2 gap-4">
                <div class="text-center">
                    <p class="text-[9px] font-black text-slate-500 uppercase">Pedidos</p>
                    <p class="text-lg font-black text-white italic">0</p>
                </div>
                <div class="text-center border-l border-slate-800/50">
                    <p class="text-[9px] font-black text-slate-500 uppercase">Puntos</p>
                    <p class="text-lg font-black text-emerald-400 italic">150</p>
                </div>
            </div>
        </div>

        <nav class="bg-slate-900/40 border border-slate-800/50 rounded-[2rem] p-4 backdrop-blur-md">
            <p class="px-4 py-2 text-[10px] font-black text-slate-600 uppercase tracking-widest">Navegación</p>
            <div class="space-y-1 mt-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-600/10 border border-blue-500/20 rounded-xl text-blue-400 text-xs font-bold italic transition-all shadow-[0_0_15px_rgba(59,130,246,0.1)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Dashboard
                </a>
                <a href="/user/profile" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800/40 rounded-xl text-xs font-bold italic transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Mi Perfil
                </a>
            </div>
        </nav>
    </aside>

    <main class="flex-1 space-y-10">

        <div class="relative overflow-hidden bg-slate-900/40 border border-slate-800/50 rounded-[2.5rem] p-8 backdrop-blur-2xl shadow-2xl">
            <h2 class="text-4xl md:text-5xl font-black text-white italic tracking-tighter uppercase leading-none">
                Gestión de <span class="text-blue-500">Cuenta</span>
            </h2>
            <p class="mt-2 text-slate-500 font-bold uppercase tracking-[0.2em] text-[10px]">
                Centro operativo de usuario autorizado
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('products.index') }}" class="group bg-slate-900/40 border border-slate-800/50 p-8 rounded-[2rem] hover:border-blue-500/50 transition-all overflow-hidden relative">
                <div class="relative z-10">
                    <div class="h-12 w-12 bg-blue-500/10 border border-blue-500/20 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-width="2"/></svg>
                    </div>
                    <h3 class="text-xl font-black text-white italic uppercase tracking-tighter">Catálogo Global</h3>
                    <p class="text-slate-500 text-[11px] mt-1 leading-relaxed">Accede al stock tecnológico actualizado.</p>
                </div>
                <div class="mt-6">
                    <div class="w-fit bg-blue-600 px-6 py-2 rounded-lg text-white font-black uppercase tracking-widest text-[9px] group-hover:bg-blue-500 transition-colors shadow-lg shadow-blue-900/40">
                        Entrar
                    </div>
                </div>
            </a>

            <div class="bg-slate-900/40 border border-slate-800/50 p-8 rounded-[2rem] backdrop-blur-xl group">
                <div class="h-12 w-12 bg-purple-500/10 border border-purple-500/20 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" stroke-width="2" stroke-linecap="round"/></svg>
                </div>
                <h3 class="text-xl font-black text-white italic uppercase tracking-tighter">Asistencia</h3>
                <p class="text-slate-500 text-[11px] mt-1">Soporte técnico para tus pedidos y envíos.</p>
                <div class="mt-6 flex items-center gap-2 text-purple-400 font-black text-[9px] uppercase tracking-widest">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500 animate-pulse"></span> Sistema de Tickets Online
                </div>
            </div>
        </div>

        <div class="bg-slate-900/40 border border-slate-800/50 rounded-[2.5rem] p-8 overflow-hidden">
            <h4 class="text-white font-black italic uppercase tracking-widest text-xs mb-6 flex items-center gap-3">
                <span class="w-6 h-[1px] bg-slate-700"></span> Logs Recientes
            </h4>
            <div class="text-center py-10 bg-slate-950/20 border border-slate-800/50 rounded-2xl">
                <p class="text-slate-600 font-black uppercase tracking-[0.2em] text-[10px] italic">Sincronizando registros con el servidor central...</p>
            </div>
        </div>
    </main>
</div>
