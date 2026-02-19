<x-templates.layout>
    <x-slot name="header">
        <h2 class="text-4xl font-black text-white italic uppercase tracking-tighter">
            Gestión de <span class="text-blue-500">API Tokens</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">
            <div class="bg-slate-800/40 border border-slate-700/50 p-8 rounded-[2.5rem] backdrop-blur-xl shadow-2xl transition-all" data-aos="fade-up">
                @livewire('api.api-token-manager')
            </div>
        </div>
    </div>
</x-templates.layout>
