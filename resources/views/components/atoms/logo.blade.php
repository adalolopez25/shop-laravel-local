@props([
    'class' => '',
    'textSize' => ''
])

<?php
    $TextSizes = [
        'sm' => 'text-2xl',
        'md' => 'text-4xl',
        'lg' => 'text-5xl'
    ]; // <-- Faltaba punto y coma

    // Usamos $ para la variable y definimos un fallback seguro
    $mySizes = $TextSizes[$textSize] ?? $TextSizes['sm'];
?>

<div class="flex items-center gap-3 {{ $class }}">
    <svg class="w-9 h-9 text-blue-500 shadow-blue-500/50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2L3.5 7V17L12 22L20.5 17V7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M12 22V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M20.5 7L12 12L3.5 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span class="text-white font-black italic uppercase tracking-tighter {{ $mySizes }}">
        MY<span class="text-blue-500">SHOP</span>
    </span>
</div>
