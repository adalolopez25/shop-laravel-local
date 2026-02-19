@props(['type' => 'text'])

<input type="{{ $type }}"
    {{ $attributes->merge(['class' => 'border border-gray-300 rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500']) }}
