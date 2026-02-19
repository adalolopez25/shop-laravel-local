<x-guest-layout>
    {{-- Inicializamos el estado de carga con Alpine --}}
    <div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-r from-slate-900 via-black to-slate-800 py-12" x-data="{ loading: false }">

        {{-- Tarjeta de Registro Premium --}}
        <div class="w-full sm:max-w-md px-8 py-10 bg-transparent border border-slate-700/50 backdrop-blur-xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] rounded-[3rem]" data-aos="zoom-in">

            <div class="flex justify-center mb-8">
                <x-authentication-card-logo />
            </div>

            <div class="text-center mb-10">
                <h1 class="text-3xl font-black text-white italic uppercase tracking-tighter">
                    Nueva <span class="text-blue-500">Cuenta</span>
                </h1>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-2">Únete a la red TechStore</p>
            </div>

            <x-validation-errors class="mb-4 bg-red-500/10 p-4 rounded-2xl border border-red-500/20 text-red-400 text-xs" />

            {{-- Al enviar, loading pasa a true --}}
            <form method="POST" action="{{ route('register') }}" class="space-y-5" @submit="loading = true">
                @csrf

                {{-- Name --}}
                <div class="space-y-1">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">{{ __('Name') }}</label>
                    <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 focus:ring-0 outline-none transition-all shadow-inner"
                        placeholder="Nombre completo" />
                </div>

                {{-- Email --}}
                <div class="space-y-1">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 focus:ring-0 outline-none transition-all shadow-inner"
                        placeholder="correo@ejemplo.com" />
                </div>

                {{-- Password --}}
                <div class="space-y-1">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">{{ __('Password') }}</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 focus:ring-0 outline-none transition-all shadow-inner"
                        placeholder="••••••••" />
                </div>

                {{-- Confirm Password --}}
                <div class="space-y-1">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">{{ __('Confirm Password') }}</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 focus:ring-0 outline-none transition-all shadow-inner"
                        placeholder="••••••••" />
                </div>

                {{-- Términos y Condiciones --}}
                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="mt-4">
                        <label for="terms" class="flex items-center cursor-pointer group">
                            <x-checkbox name="terms" id="terms" required class="rounded border-slate-700 bg-slate-900 text-blue-500 focus:ring-blue-500/20" />
                            <div class="ms-2 text-xs text-slate-500 group-hover:text-slate-300 transition-colors">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-blue-400 hover:text-blue-300 font-bold">'.__('Terms of Service').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-blue-400 hover:text-blue-300 font-bold">'.__('Privacy Policy').'</a>',
                                ]) !!}
                            </div>
                        </label>
                    </div>
                @endif

                {{-- Acciones con Spinner --}}
                <div class="flex flex-col items-center gap-4 pt-4">
                    <button type="submit" :disabled="loading"
                        class="w-full bg-blue-600 hover:bg-blue-500 text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-600/20 transition-all uppercase tracking-[0.2em] text-sm active:scale-95 flex justify-center items-center gap-3">

                        {{-- SVG del Spinner (Solo se muestra cuando loading es true) --}}
                        <svg x-show="loading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>

                        <span x-text="loading ? 'Creando cuenta...' : '{{ __('Register') }}'"></span>
                    </button>

                    <a class="text-xs font-bold text-slate-400 hover:text-white transition-all uppercase tracking-tighter underline underline-offset-4" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
