@props([
    'color' => 'blue',
    'size' => 'md',
    ])

<? $colors = [
        'blue' => 'bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow-lg transition-all transform cursor-pointer    ',
        'red' => 'bg-red-500 hover:bg-red-600 text-white rounded-lg',
        'green' => 'bg-green-600 cursor-pointer transform transition-all shadow-lg hover:bg-green-700 duration-200',
    ];

    $sizes = [
        'sm' => 'p-1 text-sm',
        'md' => 'p-3 text-base',
        'lg' => 'p-4 text-lg',
    ];


    $colorClass = $colors[$color] ?? $colors['blue'];
    $sizeClass = $sizes[$size] ?? $sizes['md']
?>

<button {{ $attributes->merge(['class' => "hover:transition-all hover:duration-500 hover:transform p-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600  font-bold  italic tracking-wider $colorClass $sizeClass "]) }}>
    {{ $slot }}
</button>
