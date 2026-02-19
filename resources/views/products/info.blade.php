<x-templates.layout>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center" data-aos="fade-up">
        <div class="relative group">
            <div
                class="absolute -inset-4 bg-gradient-to-r from-blue-600 to-emerald-500 rounded-[3rem] blur-2xl opacity-20 group-hover:opacity-40 transition duration-1000">
            </div>
            <div class="relative bg-slate-800 border-4 border-slate-700 p-4 rounded-[3rem] overflow-hidden shadow-2xl">
                <img src="{{ $product->full_image_url }}"
                    class="w-full h-auto rounded-[2rem] object-cover aspect-square" alt="{{ $product->name }}">
            </div>
        </div>

        <div class="space-y-8">
            <div class="space-y-2">
                <span class="text-blue-500 font-mono font-black tracking-[0.3em] uppercase">Detalles Técnicos</span>
                <h1 class="text-6xl font-black text-white tracking-tighter leading-none">{{ $product->name }}</h1>
                <p class="text-slate-500 font-mono">ID Registro: #{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>

            <div class="bg-slate-800/50 border-l-4 border-blue-600 p-8 rounded-2xl backdrop-blur-md">
                <p class="text-slate-300 text-xl leading-relaxed italic">
                    "{{ $product->description ?? 'Sin descripción disponible para este artículo.' }}"
                </p>
            </div>

            <div class="flex items-end gap-4">
                <div class="bg-slate-800 border border-slate-700 px-10 py-6 rounded-3xl">
                    <span class="text-slate-500 text-xs uppercase font-black block mb-2">Precio de Venta</span>
                    <span
                        class="text-5xl font-black text-emerald-400 font-mono">${{ number_format($product->price, 2) }}</span>
                </div>
            </div>

            @if (@auth()->user()->role === 'admin')
                {
                <a href="{{ route('products.edit', $product->id) }}"
                    class="px-8 py-4 bg-blue-600 hover:bg-blue-500 rounded-2xl font-black transition-all shadow-lg shadow-blue-600/20">
                    EDITAR PRODUCTO
                </a>
                <div class="flex gap-4 pt-6">
                    <a href="{{ route('products.index') }}"
                        class="px-8 py-4 bg-slate-700 hover:bg-slate-600 rounded-2xl font-black transition-all">
                        VOLVER
                    </a>

                </div>
                }
            @else
                <div class="flex gap-4 pt-6 mr-10 items-center justify-end">
                    <a href="{{ route('products.index') }}"
                        class=" px-8 py-4 bg-slate-700 hover:bg-slate-600 rounded-2xl font-black transition-all w-[300px] text-center">
                        VOLVER
                    </a>

                </div>
            @endif
        </div>
    </div>
</x-templates.layout>
