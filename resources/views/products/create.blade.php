<x-templates.layout>
    <div class="max-w-3xl mx-auto py-8" data-aos="fade-up">
        <h2 class="text-4xl font-black text-white mb-8 italic uppercase tracking-tighter">Nuevo <span
                class="text-blue-500">Producto</span></h2>

        <div class="bg-slate-800/40 border border-slate-700 p-10 rounded-[2.5rem] backdrop-blur-xl shadow-2xl">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">Nombre del
                        Producto</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 outline-none transition-all shadow-inner"
                        placeholder="Ej: Teclado Mecánico RGB">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">Precio
                            USD</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" required
                            class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 outline-none transition-all shadow-inner"
                            placeholder="0.00">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">Stock
                            Inicial</label>
                        <input type="number" name="stock" value="{{ old('stock') }}" min="0" required
                            class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 outline-none transition-all shadow-inner"
                            placeholder="Ej: 10">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-slate-400 text-sm font-bold mb-2" for="category">
                        Categoría
                    </label>
                    <select name="category" id="category"
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                        <option value="">Seleccionar categoría</option>
                        <option value="technology"
                            {{ old('category', $product->category ?? '') == 'technology' ? 'selected' : '' }}>🎮
                            Tecnología & Gaming</option>
                        <option value="audio"
                            {{ old('category', $product->category ?? '') == 'audio' ? 'selected' : '' }}>🎧 Audio &
                            Sonido</option>
                        <option value="peripherals"
                            {{ old('category', $product->category ?? '') == 'peripherals' ? 'selected' : '' }}>⌨️
                            Periféricos</option>
                        <option value="office"
                            {{ old('category', $product->category ?? '') == 'office' ? 'selected' : '' }}>💼 Oficina &
                            Productividad</option>
                        <option value="photography"
                            {{ old('category', $product->category ?? '') == 'photography' ? 'selected' : '' }}>📸
                            Fotografía & Video</option>
                        <option value="smart_home"
                            {{ old('category', $product->category ?? '') == 'smart_home' ? 'selected' : '' }}>🏠 Smart
                            Home</option>
                        <option value="wearables"
                            {{ old('category', $product->category ?? '') == 'wearables' ? 'selected' : '' }}>⌚
                            Wearables</option>
                    </select>
                    @error('category')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">Imagen del
                        Producto <span class="text-xs text-slate-400">(Opcional)</span></label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div
                            class="bg-slate-900 rounded-2xl p-2 border border-slate-700 flex flex-col items-center justify-center min-h-[140px]">
                            <p class="text-[10px] text-slate-500 uppercase mb-2">Vista Previa:</p>
                            <img id="preview" src="https://placehold.co/400x400?text=Sin+Imagen"
                                class="h-24 w-24 object-cover rounded-xl border border-slate-700 shadow-lg">
                        </div>

                        <div
                            class="md:col-span-2 border-2 border-dashed border-slate-700 rounded-2xl p-6 flex flex-col items-center justify-center hover:border-blue-500 transition-colors relative group">
                            <input type="file" name="image" id="imageInput" accept="image/*"
                                class="absolute inset-0 opacity-0 cursor-pointer">
                            <div id="uploadIcon" class="flex flex-col items-center transition-all">
                                <svg class="w-8 h-8 text-slate-600 group-hover:text-blue-500 mb-2 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <p id="fileName" class="text-slate-400 text-sm font-medium text-center">Haz clic para
                                    subir imagen (opcional)</p>
                            </div>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">Descripción</label>
                    <textarea name="description" rows="3"
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 outline-none transition-all shadow-inner resize-none"
                        placeholder="Detalles técnicos...">{{ old('description') }}</textarea>
                </div>

                <div class="flex flex-col md:flex-row gap-4 pt-4">
                    <button type="submit"
                        class="flex-[2] bg-blue-600 hover:bg-blue-500 text-white font-black py-5 rounded-2xl shadow-xl shadow-blue-600/20 transition-all uppercase tracking-widest">GUARDAR
                        PRODUCTO</button>
                    <a href="{{ route('products.index') }}"
                        class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-black py-5 rounded-2xl text-center transition-all flex items-center justify-center uppercase tracking-widest text-sm">CANCELAR</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('imageInput').onchange = function() {
            const [file] = this.files;
            if (file) {
                document.getElementById('fileName').innerHTML =
                    `<span class="text-blue-400 font-bold">${file.name}</span>`;
                document.getElementById('preview').src = URL.createObjectURL(file);
                document.getElementById('uploadIcon').querySelector('svg').classList.replace('text-slate-600',
                    'text-blue-500');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const skeleton = document.getElementById('skeleton-container');
            if (skeleton) skeleton.style.display = 'none';
        });
    </script>
</x-templates.layout>
