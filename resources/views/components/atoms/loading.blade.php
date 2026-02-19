{{-- resources/views/components/loading.blade.php --}}
@props([
    'size' => 'md',
    'color' => 'text-blue-500', {{-- Azul vibrante acorde a tu diseño --}}
    'overlay' => false
])

@php
    $sizes = [
        'sm' => 'w-6 h-6 border-2',
        'md' => 'w-10 h-10 border-4',
        'lg' => 'w-16 h-16 border-[5px]',
        'xl' => 'w-24 h-24 border-[6px]',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

@if($overlay)
    {{-- Overlay con desenfoque de cristal (backdrop-blur) --}}
    <div class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-slate-950/80 backdrop-blur-md animate-in fade-in duration-700">
@endif

<div role="status" class="flex flex-col items-center justify-center">
    <div class="relative">
        {{-- Aro de fondo (Sutil) --}}
        <div class="{{ $sizeClass }} rounded-full border-slate-800"></div>

        {{-- Aro animado con brillo --}}
        <div class="absolute inset-0 {{ $sizeClass }} rounded-full border-t-transparent animate-spin {{ $color }} border-current shadow-[0_0_15px_-3px_rgba(59,130,246,0.5)]"></div>

        {{-- Punto central decorativo --}}
        <div class="absolute inset-0 m-auto w-1/4 h-1/4 bg-blue-500/20 rounded-full blur-sm animate-pulse"></div>
    </div>

    {{-- Slot para texto con la misma tipografía del Inventario --}}
    @if($slot->isNotEmpty())
        <div class="mt-6 text-[20px] font-black uppercase tracking-[0.4em] {{ $color }} animate-pulse">
            {{ $slot }}
        </div>
    @else
        <span class="sr-only">Loading...</span>
    @endif
</div>

@if($overlay)
    </div>
@endif
