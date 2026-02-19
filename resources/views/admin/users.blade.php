<x-templates.layout>
    @push('styles')
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <style>
            /* Efecto de resplandor para los contenedores */
            .cyber-card {
                background: rgba(15, 23, 42, 0.6);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(59, 130, 246, 0.3);
                box-shadow: 0 0 20px rgba(37, 99, 235, 0.1);
            }
            /* Botones circulares con neón */
            .btn-neon-edit {
                border: 2px solid #3b82f6;
                box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
                transition: all 0.3s ease;
            }
            .btn-neon-edit:hover {
                background: #3b82f6;
                box-shadow: 0 0 20px #3b82f6;
            }
            .btn-neon-delete {
                border: 2px solid #ef4444;
                box-shadow: 0 0 10px rgba(239, 68, 68, 0.5);
                transition: all 0.3s ease;
            }
            .btn-neon-delete:hover {
                background: #ef4444;
                box-shadow: 0 0 20px #ef4444;
            }
            /* Badge de Rol Estilo Píldora */
            .role-badge {
                border: 1px solid currentColor;
                background: rgba(0, 0, 0, 0.3);
            }
        </style>
    @endpush

    <div class="max-w-7xl mx-auto px-6 pt-10 pb-12 min-h-screen">
        {{-- Header Estilo Imagen --}}
        <div class="mb-12" data-aos="fade-right">
            <h2 class="text-6xl font-black text-white italic tracking-tighter uppercase leading-none opacity-90"
                style="text-shadow: 3px 3px 0px rgba(59, 130, 246, 0.5);">
                USUARIOS
            </h2>
            <p class="text-blue-400 font-bold mt-2 uppercase tracking-[0.3em] text-xs">
                Administración de personal y clientes
            </p>
        </div>

        {{-- Contenedor Principal (Cyber Table) --}}
        <div class="cyber-card rounded-[3rem] p-4 mb-10 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-4">
                    <thead>
                        <tr class="text-slate-400 font-black uppercase tracking-widest text-[11px]">
                            <th class="px-10 pb-2">USUARIO</th>
                            <th class="px-6 pb-2 text-center">ROL</th>
                            <th class="px-6 pb-2 text-center">EMAIL</th>
                            <th class="px-10 pb-2 text-right">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="group transition-all duration-500">
                            {{-- Info Usuario --}}
                            <td class="px-10 py-6 bg-slate-900/40 rounded-l-[2.5rem] border-y border-l border-blue-500/20 group-hover:border-blue-500/50 transition-all">
                                <div class="flex items-center gap-6">
                                    <div class="relative">
                                        <img src="{{ $user->profile_photo_url }}"
                                             class="h-16 w-16 rounded-2xl object-cover border-2 border-blue-500/50 shadow-[0_0_15px_rgba(59,130,246,0.3)]"
                                             loading="lazy"
                                             alt="{{ $user->name }}">
                                        @if($user->role === 'admin')
                                            <div class="absolute -top-2 -right-2 bg-blue-600 rounded-full p-1 shadow-lg">
                                                <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"/></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="text-white font-black uppercase tracking-tight text-lg">{{ $user->name }}</h3>
                                        <p class="text-slate-500 text-[10px] font-bold tracking-widest">ID: #{{ $user->id }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Rol --}}
                            <td class="px-6 py-6 bg-slate-900/40 border-y border-blue-500/20 group-hover:border-blue-500/50 text-center transition-all">
                                <span class="role-badge px-6 py-1.5 rounded-full text-[10px] font-black uppercase italic tracking-tighter {{ $user->role === 'admin' ? 'text-cyan-400 border-cyan-400/50' : 'text-purple-400 border-purple-400/50' }}">
                                    {{ $user->role }}
                                </span>
                            </td>

                            {{-- Email --}}
                            <td class="px-6 py-6 bg-slate-900/40 border-y border-blue-500/20 group-hover:border-blue-500/50 text-center transition-all">
                                <span class="text-slate-400 font-bold text-sm">{{ $user->email }}</span>
                            </td>

                            {{-- Acciones (Botones Circulares) --}}
                            <td class="px-10 py-6 bg-slate-900/40 rounded-r-[2.5rem] border-y border-r border-blue-500/20 group-hover:border-blue-500/50 text-right transition-all">
                                <div class="flex justify-end gap-4">
                                    <a href="#" class="btn-neon-edit h-12 w-12 rounded-full flex items-center justify-center text-white transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="form-delete">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn-neon-delete h-12 w-12 rounded-full flex items-center justify-center text-white transition-all btn-delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Paginación Cyberpunk --}}
        <div class="mt-8">
            {{ $users->links() }}
        </div>
    </div>

    @push('scripts')
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            AOS.init({ duration: 1000 });
            // Aquí iría tu script de SweetAlert que ya tienes para borrar
        </script>
    @endpush
</x-templates.layout>
