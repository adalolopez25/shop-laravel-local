<div class="flex flex-col lg:flex-row bg-transparent p-4 lg:p-6 gap-6 min-h-[calc(100vh-80px)]">

    <aside class="w-full lg:w-72 flex flex-col gap-4" data-aos="fade-right">
        <div
            class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-[2rem] p-6 shadow-xl relative overflow-hidden group">
            <div class="relative z-10 flex flex-col items-center">
                <div class="relative mb-4">
                    <div
                        class="w-20 h-20 rounded-2xl p-0.5 bg-gradient-to-tr from-blue-600 to-cyan-400 shadow-lg shadow-blue-500/20">
                        <div
                            class="w-full h-full overflow-hidden rounded-[1.2rem] bg-slate-900 flex items-center justify-center">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <img class="w-full h-full object-cover"
                                     src="{{ auth()->user()->profile_photo_url }}"
                                     alt="{{ auth()->user()->name }}"
                                     loading="lazy">
                            @else
                                <span
                                    class="text-2xl font-black text-blue-400 italic">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            @endif
                        </div>
                    </div>
                    <span
                        class="absolute bottom-1 right-1 w-4 h-4 bg-emerald-500 border-2 border-slate-900 rounded-full"></span>
                </div>

                <div class="text-center">
                    <span class="text-[9px] font-black text-blue-500 uppercase tracking-[0.3em] mb-1 block">System
                        Admin</span>
                    <h3 class="text-lg font-black text-white leading-tight italic uppercase tracking-tighter">
                        {{ auth()->user()->name }}</h3>
                </div>

                <div class="w-full h-px bg-slate-700/50 my-4"></div>

                <div class="w-full space-y-2">
                    <div class="flex justify-between items-center text-[10px]">
                        <span class="text-slate-500 uppercase font-black">Nivel</span>
                        <span class="text-blue-400 font-bold uppercase">Root_Level</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-slate-800/20 border border-slate-700/30 rounded-[1.5rem] p-2 backdrop-blur-md">
            <nav class="flex flex-col gap-1">
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600/10 border border-blue-500/20 text-blue-400 font-black text-[10px] uppercase tracking-widest transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16" stroke-width="2.5" stroke-linecap="round" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('profile.show') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 font-black text-[10px] uppercase tracking-widest transition-all hover:bg-slate-700/30 hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2.5"
                            stroke-linecap="round" />
                    </svg>
                    Perfil
                </a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 flex flex-col gap-6" data-aos="fade-left">
        <div class="flex flex-col">
            <h1 class="text-4xl md:text-5xl font-black text-white italic tracking-tighter uppercase leading-none">
                Panel de <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-cyan-400">Control</span>
            </h1>
            <p class="text-slate-500 font-medium text-sm mt-2">
                Operaciones activas en <span class="text-blue-400/80 italic font-bold">TechStore Pro</span>.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <a href="{{ route('products.index') }}"
                class="group bg-slate-800/30 border border-slate-700/50 p-6 rounded-[2rem] hover:border-emerald-500/40 transition-all duration-500 shadow-lg relative overflow-hidden">
                <div class="relative z-10 flex flex-col h-full">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="p-3 bg-emerald-500/10 rounded-xl group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                                    stroke-width="2" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-black text-white italic uppercase tracking-tighter">Inventario</h2>
                    </div>
                    <p class="text-slate-500 text-xs leading-relaxed mb-6">Gestión de stock, precios y catálogo de
                        productos.</p>
                    <div class="mt-auto flex justify-between items-center">
                        <span class="text-[9px] font-black uppercase tracking-widest text-emerald-400">Acceder al
                            Stock</span>
                        <svg class="w-4 h-4 text-emerald-400 group-hover:translate-x-2 transition-transform"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M13 7l5 5m0 0l-5 5m5-5H6" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}"
                class="group bg-slate-800/30 border border-slate-700/50 p-6 rounded-[2rem] hover:border-blue-500/40 transition-all duration-500 shadow-lg relative overflow-hidden">
                <div class="relative z-10 flex flex-col h-full">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="p-3 bg-blue-500/10 rounded-xl group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                                    stroke-width="2" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-black text-white italic uppercase tracking-tighter">Usuarios</h2>
                    </div>
                    <p class="text-slate-500 text-xs leading-relaxed mb-6">Administración de perfiles, roles y accesos.
                    </p>
                    <div class="mt-auto flex justify-between items-center">
                        <span class="text-[9px] font-black uppercase tracking-widest text-blue-400">Ver
                            Directorio</span>
                        <svg class="w-4 h-4 text-blue-400 group-hover:translate-x-2 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M13 7l5 5m0 0l-5 5m5-5H6" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>
            </a>
        </div>

        <div class="mt-8" x-data="{ tab: 'products' }" data-aos="fade-up">
            <div class="flex gap-4 mb-6 border-b border-slate-800/50 pb-4">
                <button @click="tab = 'products'"
                    :class="tab === 'products' ? 'text-blue-400 border-b-2 border-blue-500' :
                        'text-slate-500 hover:text-slate-300'"
                    class="pb-2 px-4 text-xs font-black uppercase tracking-[0.2em] transition-all">
                    📦 Inventario Reciente
                </button>
                <button @click="tab = 'users'"
                    :class="tab === 'users' ? 'text-blue-400 border-b-2 border-blue-500' :
                        'text-slate-500 hover:text-slate-300'"
                    class="pb-2 px-4 text-xs font-black uppercase tracking-[0.2em] transition-all">
                    👥 Nuevos Usuarios
                </button>
            </div>

            <div class="bg-slate-900/40 backdrop-blur-xl border border-slate-800/50 rounded-[2.5rem] overflow-hidden">

                <div x-show="tab === 'products'" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-800/30 border-b border-slate-800/50">
                                <th class="px-8 py-4 text-[10px] font-black text-slate-500 uppercase">ID</th>
                                <th class="px-8 py-4 text-[10px] font-black text-slate-500 uppercase">Producto</th>
                                <th class="px-8 py-4 text-[10px] font-black text-slate-500 uppercase text-right">Fecha
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/30">
                            @foreach ($recentProducts as $product)
                                <tr class="hover:bg-blue-500/5 transition-colors">
                                    <td class="px-8 py-4 text-[10px] font-mono text-blue-500/50">#{{ $product->id }}
                                    </td>
                                    <td class="px-8 py-4">
                                        <span class="text-xs font-bold text-slate-200">{{ $product->name }}</span>
                                    </td>
                                    <td class="px-8 py-4 text-right text-[10px] font-mono text-slate-500">
                                        {{ optional($product->created_at)->diffForHumans() ?? 'Sync' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="px-8 py-4 bg-slate-900/60 border-t border-slate-800/50">
                        {{ $recentProducts->appends(['users_page' => $recentUsers->currentPage()])->links() }}
                    </div>
                </div>

                <div x-show="tab === 'users'" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-800/30 border-b border-slate-800/50">
                                <th class="px-8 py-4 text-[10px] font-black text-slate-500 uppercase">Avatar</th>
                                <th class="px-8 py-4 text-[10px] font-black text-slate-500 uppercase">Nombre / Rol</th>
                                <th class="px-8 py-4 text-[10px] font-black text-slate-500 uppercase text-right">
                                    Registro</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/30">
                            @foreach ($recentUsers as $user)
                                <tr class="hover:bg-blue-500/5 transition-colors">
                                    <td class="px-8 py-4">
                                        <img class="w-8 h-8 rounded-lg border border-slate-700"
                                            src="{{ $user->profile_photo_url }}"
                                            alt="{{ $user->name }}"
                                            loading="lazy">
                                    </td>
                                    <td class="px-8 py-4">
                                        <p class="text-xs font-bold text-slate-200">{{ $user->name }}</p>
                                        <p class="text-[9px] text-blue-400 font-black uppercase">{{ $user->role }}
                                        </p>
                                    </td>
                                    <td class="px-8 py-4 text-right text-[10px] font-mono text-slate-500">
                                        {{ optional($user->created_at)->diffForHumans() ?? 'Sync' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="px-8 py-4 bg-slate-900/60 border-t border-slate-800/50">
                        {{ $recentUsers->appends(['products_page' => $recentProducts->currentPage()])->links() }}
                    </div>
                </div>

            </div>
        </div>
    </main>
</div>
