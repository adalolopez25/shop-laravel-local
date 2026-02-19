<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @livewireStyles
    <style>
        .custom-toast {
            border: 1px solid rgba(59, 130, 246, 0.5) !important;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.2) !important;
            backdrop-filter: blur(12px) !important;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .animate-spin {
            animation: spin 1s linear infinite !important;
        }

        /* Estilos skeleton */
        .skeleton {
            background: linear-gradient(
                90deg,
                rgba(30, 41, 59, 0.4) 25%,
                rgba(30, 41, 59, 0.6) 50%,
                rgba(30, 41, 59, 0.4) 75%
            );
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }
            100% {
                background-position: 200% 0;
            }
        }

        /* Oculta contenido durante loading */
        [data-loading="true"] > *:not(.skeleton-container) {
            opacity: 0;
            pointer-events: none;
        }

        /* Transición suave */
        .content-transition {
            transition: opacity 0.3s ease;
        }
    </style>
</head>

<body class="bg-slate-900 text-slate-100 min-h-screen font-sans selection:bg-blue-500 selection:text-white overflow-x-hidden">

    <x-organisms.navbar />

    {{-- Spinner solo para formularios (login, register, edit) --}}
    <div wire:loading.delay class="spinner-container">
        <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-950/50 backdrop-blur-sm">
            <x-atoms.loading>Please Wait...</x-atoms.loading>
        </div>
    </div>

    <main id="main-content" class="content-transition">
        {{-- Contenedor para skeleton --}}
        <div id="skeleton-container" class="skeleton-container hidden">
            @if(request()->routeIs('products.*') && !request()->routeIs('products.create', 'products.edit'))
                <x-skeleton type="product" :count="8" grid="grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" />
            @else
                {{-- Spinner por defecto para otras vistas --}}
                <div class="fixed inset-0 z-[9998] flex items-center justify-center bg-slate-950/50 backdrop-blur-sm">
                    <x-atoms.loading>Loading...</x-atoms.loading>
                </div>
            @endif
        </div>

        {{-- Contenido real --}}
        <div id="content-area">
            {{ $slot }}
        </div>
    </main>

    @livewireScripts
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // --- 1. DETECTAR TIPO DE VISTA ---
        const isProductView = window.location.pathname.includes('/products') &&
                            !window.location.pathname.includes('/create') &&
                            !window.location.pathname.includes('/edit');

        // --- 2. LOGICA DE SKELETON PARA PRODUCTOS ---
        let isLoading = false;
        let skeletonTimeout;

        function showSkeleton() {
            if (!isProductView) return;

            isLoading = true;
            const skeleton = document.getElementById('skeleton-container');
            const content = document.getElementById('content-area');

            if (skeleton && content) {
                skeleton.classList.remove('hidden');
                content.style.opacity = '0.3';
                skeleton.style.opacity = '1';

                // Asegurar que se vea
                skeletonTimeout = setTimeout(() => {
                    skeleton.style.opacity = '1';
                }, 50);
            }
        }

        function hideSkeleton() {
            if (!isProductView) return;

            isLoading = false;
            const skeleton = document.getElementById('skeleton-container');
            const content = document.getElementById('content-area');

            if (skeleton && content) {
                clearTimeout(skeletonTimeout);

                // Transición suave
                skeleton.style.opacity = '0';
                content.style.opacity = '1';

                setTimeout(() => {
                    skeleton.classList.add('hidden');
                }, 300);
            }
        }

        // --- 3. INICIALIZAR AOS ---
        AOS.init({
            duration: 800,
            once: false,
            easing: 'ease-out-back'
        });

        // --- 4. LOADER INICIAL ---
        const initialLoader = document.getElementById('initial-loader');

        if (initialLoader) {
            // Para vistas de productos, mostrar skeleton
            if (isProductView) {
                setTimeout(() => {
                    showSkeleton();
                    setTimeout(hideSkeleton, 1000); // Simular carga
                }, 100);
            }

            // Cerrar loader inicial
            setTimeout(() => {
                if (initialLoader) {
                    initialLoader.style.opacity = '0';
                    setTimeout(() => initialLoader.remove(), 500);
                }
            }, 800);
        }

        // Seguridad: forzar cierre
        setTimeout(() => {
            if (initialLoader) initialLoader.remove();
            hideSkeleton();
        }, 2000);

        // --- 5. INTERCEPTAR NAVEGACIÓN PARA PRODUCTOS ---
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (!link || link.target === '_blank' || link.href.includes('#')) return;

            // Solo interceptar navegación dentro de productos
            if (link.href.includes('/products') &&
                !link.href.includes('/create') &&
                !link.href.includes('/edit')) {

                e.preventDefault();
                showSkeleton();

                // Navegar después de mostrar skeleton
                setTimeout(() => {
                    window.location.href = link.href;
                }, 100);
            }
        });

        // --- 6. MANEJAR BACK/FORWARD ---
        window.addEventListener('popstate', function() {
            if (isProductView) {
                showSkeleton();
                setTimeout(hideSkeleton, 800);
            }
        });

        // --- 7. TOAST DE ÉXITO ---
        @if (session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'bottom-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#1e293b',
                color: '#f8fafc',
                iconColor: '#3b82f6',
                customClass: { popup: 'custom-toast rounded-2xl' }
            });
            Toast.fire({
                icon: 'success',
                title: "<span class='font-bold uppercase text-xs tracking-widest'>{{ session('success') }}</span>"
            });
        @endif

        // --- 8. ESCONDER SKELETON CUANDO TODO CARGUE ---
        window.addEventListener('load', hideSkeleton);
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(hideSkeleton, 1500);
        });
    </script>

</body>
</html>
