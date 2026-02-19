@if($type === 'product')
    {{-- Skeleton para grid de productos --}}
    <div class="{{ $grid }} gap-8">
        @for($i = 0; $i < $count; $i++)
            <div class="animate-pulse">
                {{-- Card skeleton --}}
                <div class="bg-slate-800/40 border border-slate-700/50 rounded-[2.5rem] overflow-hidden backdrop-blur-xl flex flex-col shadow-2xl">

                    {{-- Imagen skeleton --}}
                    <div class="relative h-64 bg-gradient-to-br from-slate-800 to-slate-900 overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-slate-700/20 to-transparent animate-shimmer"></div>
                    </div>

                    <div class="p-8 flex flex-col flex-grow">
                        {{-- Título skeleton --}}
                        <div class="h-8 bg-slate-700/50 rounded-xl mb-4 w-3/4"></div>

                        {{-- Descripción skeleton --}}
                        <div class="space-y-2 mb-8">
                            <div class="h-4 bg-slate-700/30 rounded w-full"></div>
                            <div class="h-4 bg-slate-700/30 rounded w-2/3"></div>
                        </div>

                        {{-- Precio skeleton --}}
                        <div class="h-10 bg-gradient-to-r from-slate-700/50 to-slate-800/50 rounded-2xl w-1/3 mb-6"></div>

                        {{-- Botones skeleton --}}
                        <div class="mt-auto">
                            <div class="grid grid-cols-2 gap-3">
                                <div class="h-12 bg-slate-700/50 rounded-2xl"></div>
                                <div class="h-12 bg-slate-700/50 rounded-2xl"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endfor
    </div>
@elseif($type === 'table')
    {{-- Skeleton para tablas --}}
    <div class="animate-pulse">
        <div class="space-y-4">
            @for($i = 0; $i < $count; $i++)
                <div class="h-16 bg-slate-800/40 rounded-2xl"></div>
            @endfor
        </div>
    </div>
@elseif($type === 'card')
    {{-- Skeleton para cards simples --}}
    <div class="animate-pulse">
        <div class="bg-slate-800/40 rounded-2xl p-6 space-y-4">
            <div class="h-6 bg-slate-700/50 rounded w-1/2"></div>
            <div class="h-4 bg-slate-700/30 rounded w-full"></div>
            <div class="h-4 bg-slate-700/30 rounded w-2/3"></div>
        </div>
    </div>
@endif

<style>
    .animate-shimmer {
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite linear;
    }

    @keyframes shimmer {
        0% {
            transform: translateX(-100%);
        }
        100% {
            transform: translateX(100%);
        }
    }
</style>
