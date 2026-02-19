<x-templates.layout>
    <x-slot name="header">
        <h2 class="text-4xl font-black text-white italic uppercase tracking-tighter">
            Mi <span class="text-blue-500">Perfil</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">

            {{-- Sección: Información de Perfil --}}
            @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                <div class="bg-slate-800/40 border border-slate-700/50 p-8 rounded-[2.5rem] backdrop-blur-xl shadow-2xl transition-all hover:border-slate-600" data-aos="fade-up">
                    @livewire('profile.update-profile-information-form')
                </div>
            @endif

            {{-- Sección: Seguridad / Contraseña --}}
            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                <div class="bg-slate-800/40 border border-slate-700/50 p-8 rounded-[2.5rem] backdrop-blur-xl shadow-2xl transition-all hover:border-slate-600" data-aos="fade-up" data-aos-delay="100">
                    @livewire('profile.update-password-form')
                </div>
            @endif

            {{-- Sección: Autenticación en dos pasos --}}
            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <div class="bg-slate-800/40 border border-slate-700/50 p-8 rounded-[2.5rem] backdrop-blur-xl shadow-2xl transition-all hover:border-slate-600" data-aos="fade-up" data-aos-delay="200">
                    @livewire('profile.two-factor-authentication-form')
                </div>
            @endif

            {{-- Sección: Sesiones de Navegador --}}
            <div class="bg-slate-800/40 border border-slate-700/50 p-8 rounded-[2.5rem] backdrop-blur-xl shadow-2xl transition-all hover:border-slate-600" data-aos="fade-up">
                @livewire('profile.logout-other-browser-sessions-form')
            </div>

            {{-- Sección: Eliminar Cuenta (Peligro) --}}
            @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                <div class="bg-red-500/5 border border-red-500/20 p-8 rounded-[2.5rem] backdrop-blur-xl shadow-2xl transition-all hover:border-red-500/30" data-aos="fade-up">
                    @livewire('profile.delete-user-form')
                </div>
            @endif

        </div>
    </div>
</x-templates.layout>
