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
        /* Estilos personalizados para el Toast */
        .custom-toast {
            border: 1px solid rgba(59, 130, 246, 0.5) !important;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.2) !important;
            backdrop-filter: blur(12px) !important;
        }

        /* Animación global de rotación */
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .animate-spin {
            animation: spin 1s linear infinite !important;
        }

        /* AOS Setup: Evita parpadeos antes de cargar */
        [data-aos] {
            pointer-events: none;
        }
        .aos-animate {
            pointer-events: auto;
        }
    </style>
</head>

<body class="bg-slate-900 text-slate-100 min-h-screen font-sans selection:bg-blue-500 selection:text-white overflow-x-hidden">

    <x-organisms.navbar />

    {{--
       Spinner Global para Livewire
       Se activa automáticamente en peticiones de larga duración.
       Usamos la prop 'overlay' de tu componente directamente.
    --}}
    <div wire:loading.delay>
        <x-atoms.loading overlay>Cargando...</x-atoms.loading>
    </div>

    {{-- Contenido principal --}}
    <main id="main-content" class="transition-opacity duration-300">
        {{ $slot }}
    </main>

    @livewireScripts
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // --- 1. CONFIGURACIÓN AOS ---
        const isFormView = ['/login', '/register', '/create', '/edit']
                           .some(path => window.location.pathname.includes(path));

        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-back',
            disable: isFormView
        });

        // --- 2. EFECTO DE CARGA AL SALIR ---
        // Útil para cuando el navegador tarda en procesar el cambio de ruta
        window.addEventListener('beforeunload', function() {
            // Aquí podrías usar un componente simple o dejarlo así para no sobrecargar
            const loader = document.createElement('div');
            loader.className = "fixed inset-0 z-[10000] flex items-center justify-center bg-slate-950/80 backdrop-blur-md";
            loader.innerHTML = '<div class="w-12 h-12 rounded-full border-4 border-slate-800 border-t-blue-500 animate-spin"></div>';
            document.body.appendChild(loader);
        });

        // --- 3. TOAST DE ÉXITO (SweetAlert2) ---
        @if (session('success'))
            Swal.mixin({
                toast: true,
                position: 'bottom-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#1e293b',
                color: '#f8fafc',
                iconColor: '#3b82f6',
                customClass: { popup: 'custom-toast rounded-2xl' }
            }).fire({
                icon: 'success',
                title: "<span class='font-bold uppercase text-xs tracking-widest'>{{ session('success') }}</span>"
            });
        @endif
    </script>

</body>
</html>
