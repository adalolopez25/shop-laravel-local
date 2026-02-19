<x-templates.layout>
    @push('styles')
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <style>
            /* Estilos existentes... */

            /* Mejoras para skeleton */
            .skeleton-item {
                animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            }

            #myselect {
                color-scheme:dark;
            }
            #myselect>option {
                background: #48e;
                color: #fff;
                padding: 10px;
            }

            #myselect:focus option:checked {
                background: #3b82f6 linear-gradient(0deg, #3b82f6 0%, #3b82f6 100%) !important;
                color: white !important;
            }

            #myselect:focus {
                background: #023485
            }
            @keyframes skeleton-pulse {

                0%,
                100% {
                    opacity: 1;
                }

                50% {
                    opacity: .5;
                }
            }

            /* Smooth transitions */
            .content-fade {
                transition: opacity 0.5s ease-in-out;
            }
        </style>
    @endpush

    <div class="max-w-7xl mx-auto px-6 lg:px-8 pt-4 pb-12">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6" data-aos="fade-down">
            <div>
                <h2 class="text-5xl font-black text-white italic tracking-tighter uppercase">
                    {{ auth()->user()->role === 'admin' ? 'Inventario' : 'Explorar Tienda' }}
                </h2>
                <p class="text-slate-500 font-bold mt-2 uppercase tracking-widest text-xs">
                    {{ auth()->user()->role === 'admin' ? 'Gestión interna de productos' : 'Catálogo de productos' }}
                </p>
            </div>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('products.create') }}"
                    class="bg-emerald-600 hover:bg-emerald-500 px-10 py-4 rounded-2xl text-white font-black transition-all shadow-lg shadow-emerald-600/20 flex items-center gap-3 transform hover:-translate-y-1 text-xs tracking-widest">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                    </svg>
                    AÑADIR PRODUCTO
                </a>
            @endif
        </div>

        {{-- FILTRO SIMPLE AÑADIDO --}}
        <div class="mb-12" data-aos="fade-right">
            <div
                class="bg-slate-800/40 border border-slate-700/50 rounded-3xl backdrop-blur-xl shadow-2xl overflow-hidden">
                <div class="px-8 py-6">
                    <form action="{{ route('products.index') }}" method="GET"
                        class="space-y-6 md:space-y-0 md:flex md:space-x-6 items-end">
                        {{-- Búsqueda --}}
                        <div class="flex-1">
                            <label class="text-slate-500 text-xs font-black uppercase tracking-widest block mb-2">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                BUSCAR PRODUCTO
                            </label>
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Nombre o descripción..."
                                    class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all pl-12">
                                <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Categoría --}}
                        <div class="md:w">
                            <label class="text-slate-500 text-xs font-black uppercase tracking-widest block mb-2">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                CATEGORÍA
                            </label>
                            <select name="category" id="myselect"
                                class="filter-select w-full bg-slate-900 border border-slate-700 rounded-2xl p-4 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                                <option value="">Todas las categorías</option>
                                <option value="technology" {{ request('category') == 'technology' ? 'selected' : '' }}>
                                    Tecnología & Gaming</option>
                                <option value="audio" {{ request('category') == 'audio' ? 'selected' : '' }}> Audio &
                                    Sonido</option>
                                <option value="peripherals"
                                    {{ request('category') == 'peripherals' ? 'selected' : '' }}> Periféricos</option>
                                <option value="office" {{ request('category') == 'office' ? 'selected' : '' }}>
                                    Oficina & Productividad</option>
                            </select>
                        </div>

                        {{-- Botones --}}
                        <div class="flex space-x-3 pt-2">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-4 rounded-2xl transition-all shadow-lg shadow-blue-600/20 font-black text-xs uppercase tracking-widest">
                                FILTRAR
                            </button>
                            @if (request()->anyFilled(['search', 'category']))
                                <a href="{{ route('products.index') }}"
                                    class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-4 rounded-2xl transition-all font-black text-xs uppercase tracking-widest">
                                    LIMPIAR
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Grid de Productos --}}
        <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($products as $product)
                {{-- Usamos directamente el accesor que creamos en el modelo --}}
                @php
                    $imageUrl = $product->full_image_url;
                @endphp

                <div data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 100 }}"
                    class="product-grid-item product-card group bg-slate-800/40 border border-slate-700/50 rounded-[2.5rem] overflow-hidden hover:border-blue-500/50 transition-all duration-500 backdrop-blur-xl flex flex-col shadow-2xl relative">

                    <div class="relative h-64 overflow-hidden bg-slate-900">
                        {{-- CAMBIO AQUÍ: Verificamos si existe la ruta en la base de datos --}}
                        @if ($product->image)
                            <img src="{{ $imageUrl }}" loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-700 opacity-80 group-hover:opacity-100 group-hover:scale-125 group-hover:rotate-6 transform">

                            <div
                                class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500 bg-slate-900/40 backdrop-blur-sm">
                                <button onclick="openImageModal('{{ $imageUrl }}', '{{ $product->name }}')"
                                    class="bg-white/10 hover:bg-blue-600 text-white p-4 rounded-full border border-white/20 transform hover:scale-110 transition-all shadow-2xl">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        @else
                            <div
                                class="w-full h-full flex items-center justify-center text-slate-700 font-black tracking-widest text-[10px] uppercase">
                                Sin Imagen
                            </div>
                        @endif

                        <div class="absolute top-4 right-4">
                            <span
                                class="bg-slate-900/90 backdrop-blur-md text-emerald-400 px-4 py-2 rounded-2xl font-black text-lg border border-emerald-500/20 shadow-xl">
                                ${{ number_format($product->price, 2) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-8 flex flex-col flex-grow">
                        <h3
                            class="text-2xl font-black text-white mb-2 group-hover:text-blue-400 transition-colors tracking-tight truncate uppercase">
                            {{ $product->name }}
                        </h3>
                        <p class="text-slate-500 text-sm italic line-clamp-2 mb-8 leading-relaxed">
                            {{ $product->description }}
                        </p>

                        @if ($product->category)
                            <div class="mb-6 text-center">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xsm font-medium
        {{ $product->category == 'technology' ? 'bg-blue-500/20 text-blue-400' : '' }}
        {{ $product->category == 'audio' ? 'bg-purple-500/20 text-purple-400' : '' }}
        {{ $product->category == 'peripherals' ? 'bg-green-500/20 text-green-400' : '' }}
        {{ $product->category == 'office' ? 'bg-yellow-500/20 text-yellow-400' : '' }}">
                                    @php
                                        $categories = [
                                            'technology' => ' Tecnología',
                                            'audio' => ' Audio',
                                            'peripherals' => '⌨ Periféricos',
                                            'office' => ' Oficina',
                                            'photography' => ' Fotografía',
                                            'smart_home' => ' Smart Home',
                                            'wearables' => ' Wearables',
                                        ];
                                    @endphp
                                    {{ $categories[$product->category] ?? $product->category }}
                                </span>
                            </div>
                        @endif
                        <div class="mt-auto flex flex-col gap-3">
                            @if (auth()->user()->role === 'admin')
                                <div class="grid grid-cols-2 gap-3">
                                    <a href="{{ route('products.edit', $product->id) }}"
                                        class="bg-slate-700/50 hover:bg-blue-600 text-white text-center py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all">Editar</a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                        class="form-delete">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                            class="w-full bg-slate-700/50 hover:bg-red-600 text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all btn-delete">Borrar</button>
                                    </form>
                                </div>
                            @else
                                <a href="{{ route('products.show', $product->id) }}"
                                    class="w-full bg-blue-600 hover:bg-blue-500 text-white text-center py-5 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all shadow-lg shadow-blue-600/20 active:scale-95">Ver
                                    detalles</a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full py-32 text-center text-slate-600 font-black italic uppercase tracking-widest opacity-30 text-2xl">
                    No se encontraron productos
                </div>
            @endforelse
        </div>

        {{-- Paginación Mejorada con Efectos --}}
        @if ($products->hasPages())
            <div class="mt-20 relative">
                {{-- Elemento decorativo de fondo --}}
                <div
                    class="absolute inset-0 bg-gradient-to-br from-slate-800/60 to-slate-900/40 border border-slate-700/50 rounded-3xl backdrop-blur-2xl shadow-2xl">
                </div>
                <div
                    class="absolute inset-0 bg-gradient-to-r from-blue-500/5 via-transparent to-emerald-500/5 rounded-3xl">
                </div>

                <div class="relative px-8 py-8">
                    <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
                        {{-- Información a la izquierda --}}
                        <div class="text-center lg:text-left">
                            <div class="flex flex-col sm:flex-row items-center gap-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-3 h-3 rounded-full bg-gradient-to-r from-emerald-500 to-blue-500 animate-pulse">
                                    </div>
                                    <span class="text-slate-400 text-sm font-black uppercase tracking-widest">
                                        Mostrando
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-white text-2xl font-black">{{ $products->firstItem() }}</span>
                                    <span class="text-slate-500 font-black">—</span>
                                    <span class="text-white text-2xl font-black">{{ $products->lastItem() }}</span>
                                    <span class="text-slate-400 text-sm font-bold">de</span>
                                    <span class="text-emerald-400 text-2xl font-black">{{ $products->total() }}</span>
                                </div>
                            </div>
                            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-2">
                                Página {{ $products->currentPage() }} de {{ $products->lastPage() }}
                            </p>
                        </div>

                        {{-- Botones centrados --}}
                        <div class="flex items-center gap-4">
                            {{-- Botón Anterior --}}
                            @if ($products->onFirstPage())
                                <button disabled
                                    class="page-btn group relative px-6 py-4 rounded-2xl bg-slate-900/50 text-slate-600 border border-slate-800 cursor-not-allowed transition-all duration-500">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 19l-7-7 7-7" />
                                        </svg>
                                        <span class="text-sm font-black uppercase tracking-widest">Anterior</span>
                                    </div>
                                </button>
                            @else
                                <a href="{{ $products->previousPageUrl() }}"
                                    onclick="navigateWithAnimation(event, 'left')"
                                    class="page-btn group relative px-6 py-4 rounded-2xl bg-gradient-to-r from-slate-800 to-slate-900 text-white border border-slate-700 hover:border-blue-500 transition-all duration-500 hover:-translate-y-1 shadow-lg hover:shadow-blue-500/20">
                                    {{-- Efecto hover --}}
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-blue-600/0 to-blue-600/0 group-hover:from-blue-600/10 group-hover:to-blue-600/5 rounded-2xl transition-all duration-500">
                                    </div>

                                    <div class="relative flex items-center gap-3">
                                        <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 19l-7-7 7-7" />
                                        </svg>
                                        <span class="text-sm font-black uppercase tracking-widest">Anterior</span>
                                    </div>
                                </a>
                            @endif

                            {{-- Botones de número de página --}}
                            <div class="hidden md:flex items-center gap-2">
                                @php
                                    $current = $products->currentPage();
                                    $last = $products->lastPage();
                                    $start = max(1, $current - 1);
                                    $end = min($last, $current + 1);
                                @endphp

                                @if ($start > 1)
                                    <a href="{{ $products->url(1) }}" onclick="navigateWithAnimation(event, 'right')"
                                        class="page-btn w-10 h-10 flex items-center justify-center rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white font-bold text-sm border border-slate-700 hover:border-blue-500 transition-all hover:scale-110">
                                        1
                                    </a>
                                    @if ($start > 2)
                                        <span class="text-slate-600">...</span>
                                    @endif
                                @endif

                                @for ($page = $start; $page <= $end; $page++)
                                    @if ($page == $current)
                                        <span
                                            class="page-btn w-10 h-10 flex items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-blue-800 text-white font-black text-sm border border-blue-500 shadow-lg shadow-blue-600/30">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $products->url($page) }}"
                                            onclick="navigateWithAnimation(event, $page > $current ? 'right' : 'left')"
                                            class="page-btn w-10 h-10 flex items-center justify-center rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white font-bold text-sm border border-slate-700 hover:border-blue-500 transition-all hover:scale-110">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endfor

                                @if ($end < $last)
                                    @if ($end < $last - 1)
                                        <span class="text-slate-600">...</span>
                                    @endif
                                    <a href="{{ $products->url($last) }}"
                                        onclick="navigateWithAnimation(event, 'right')"
                                        class="page-btn w-10 h-10 flex items-center justify-center rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white font-bold text-sm border border-slate-700 hover:border-blue-500 transition-all hover:scale-110">
                                        {{ $last }}
                                    </a>
                                @endif
                            </div>

                            {{-- Botón Siguiente --}}
                            @if ($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}"
                                    onclick="navigateWithAnimation(event, 'right')"
                                    class="page-btn group relative px-6 py-4 rounded-2xl bg-gradient-to-r from-slate-800 to-slate-900 text-white border border-slate-700 hover:border-blue-500 transition-all duration-500 hover:-translate-y-1 shadow-lg hover:shadow-blue-500/20">
                                    {{-- Efecto hover --}}
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-blue-600/0 to-blue-600/0 group-hover:from-blue-600/10 group-hover:to-blue-600/5 rounded-2xl transition-all duration-500">
                                    </div>

                                    <div class="relative flex items-center gap-3">
                                        <span class="text-sm font-black uppercase tracking-widest">Siguiente</span>
                                        <svg class="w-5 h-5 transition-transform group-hover:translate-x-1"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                            @else
                                <button disabled
                                    class="page-btn group relative px-6 py-4 rounded-2xl bg-slate-900/50 text-slate-600 border border-slate-800 cursor-not-allowed transition-all duration-500">
                                    <div class="flex items-center gap-3">
                                        <span class="text-sm font-black uppercase tracking-widest">Siguiente</span>
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Modal de Imagen --}}
    <div id="imageModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/90 backdrop-blur-md p-4">
        <button onclick="closeImageModal()"
            class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <div class="max-w-5xl w-full h-full flex flex-col items-center justify-center gap-4">
            <img id="modalImg" src=""
                class="max-w-full max-h-[80vh] rounded-[2rem] shadow-2xl border border-white/10 object-contain transform transition-all duration-500 scale-90">
            <h3 id="modalTitle" class="text-white text-3xl font-black italic uppercase tracking-tighter"></h3>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inicializar AOS
        AOS.init({
            duration: 800,
            once: false
        });

        // Variables para control de animaciones
        let isAnimating = false;
        let currentDirection = 'right';

        // Función para navegar con animación
        function navigateWithAnimation(event, direction) {
            if (isAnimating) {
                event.preventDefault();
                return;
            }

            event.preventDefault();
            currentDirection = direction;
            isAnimating = true;

            const href = event.currentTarget.href;

            // Aplicar animación de salida
            const productGrid = document.getElementById('product-grid');
            const items = document.querySelectorAll('.product-grid-item');

            // Aplicar animación de salida según dirección
            items.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.05}s`;
                item.classList.add(direction === 'right' ? 'slide-out-left' : 'slide-out-right');
            });

            // Deshabilitar todos los botones de paginación
            document.querySelectorAll('.page-btn').forEach(btn => {
                btn.style.pointerEvents = 'none';
                btn.style.opacity = '0.5';
            });

            // Esperar a que termine la animación de salida
            setTimeout(() => {
                // Redirigir a la nueva página
                window.location.href = href;
            }, 500);
        }

        // Función para animar entrada al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll('.product-grid-item');

            // Animación escalonada para entrada
            items.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.05}s`;
                item.classList.add('slide-in-right');

                // Remover clase después de la animación
                setTimeout(() => {
                    item.classList.remove('slide-in-right');
                }, 800);
            });

            // Re-habilitar animaciones después de un tiempo
            setTimeout(() => {
                isAnimating = false;
            }, 1000);
        });

        // Función para manejar el formulario de búsqueda con animación
        document.getElementById('searchForm')?.addEventListener('submit', function(e) {
            if (isAnimating) {
                e.preventDefault();
                return;
            }

            e.preventDefault();
            isAnimating = true;

            const items = document.querySelectorAll('.product-grid-item');

            // Animación de salida para todos los items
            items.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.03}s`;
                item.classList.add('slide-out-right');
            });

            // Esperar animación y enviar formulario
            setTimeout(() => {
                this.submit();
            }, 400);
        });

        function openImageModal(url, name) {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImg');
            document.getElementById('modalTitle').innerText = name;
            img.src = url;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => img.classList.replace('scale-90', 'scale-100'), 10);
            document.body.style.overflow = 'hidden';
        }

        function closeImageModal() {
            const modal = document.getElementById('imageModal');
            document.getElementById('modalImg').classList.replace('scale-100', 'scale-90');
            setTimeout(() => {
                modal.classList.replace('flex', 'hidden');
                document.body.style.overflow = 'auto';
            }, 300);
        }

        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                Swal.fire({
                    title: '¿ELIMINAR?',
                    text: "No podrás recuperar este producto",
                    icon: 'warning',
                    showCancelButton: true,
                    background: '#0f172a',
                    color: '#f8fafc',
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#334155',
                    confirmButtonText: 'ELIMINAR',
                    cancelButtonText: 'CANCELAR',
                    customClass: {
                        popup: 'rounded-[2.5rem] border border-slate-700 shadow-2xl',
                        title: 'font-black italic text-2xl'
                    }
                }).then((result) => {
                    if (result.isConfirmed) this.closest('.form-delete').submit();
                });
            });
        });

        // Efecto hover en botones de página
        document.querySelectorAll('.page-btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                if (!this.disabled && !isAnimating) {
                    this.style.transform = 'translateY(-2px)';
                }
            });

            btn.addEventListener('mouseleave', function() {
                if (!this.disabled) {
                    this.style.transform = 'translateY(0)';
                }
            });
        });
    </script>
</x-templates.layout>
