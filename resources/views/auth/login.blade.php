<x-guest-layout>
    {{-- Inicializamos Alpine para manejar el estado de carga --}}
    <div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-r from-slate-900 via-black to-slate-800" x-data="{ loading: false }">

        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-transparent  border border-slate-700/50 backdrop-blur-xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] rounded-[3rem]" data-aos="zoom-in">

            <div class="flex justify-center mb-8">
                <x-authentication-card-logo />
            </div>

            <div class="text-center mb-10">
                <h1 class="text-3xl font-black text-white italic uppercase tracking-tighter">
                    Bienvenido
                </h1>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-2">Acceso al Sistema de Inventario</p>
            </div>

            <x-validation-errors class="mb-4 bg-red-500/10 p-4 rounded-2xl border border-red-500/20 text-red-400 text-xs" />

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-emerald-400 bg-emerald-500/10 p-4 rounded-2xl border border-emerald-500/20">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Al hacer submit, activamos el spinner --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-6" @submit="loading = true">
                @csrf

                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 focus:ring-0 outline-none transition-all shadow-inner"
                        placeholder="admin@techstore.com" />
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-xs font-black text-slate-500 uppercase tracking-widest">{{ __('Password') }}</label>
                        @if (Route::has('password.request'))
                            <a class="text-[10px] font-bold text-blue-400 hover:text-blue-300 transition-colors uppercase" href="{{ route('password.request') }}">
                                {{ __('Forgot?') }}
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 focus:ring-0 outline-none transition-all shadow-inner"
                        placeholder="••••••••" />
                </div>

                <div class="flex items-center justify-between px-1">
                    <label for="remember_me" class="flex items-center cursor-pointer group">
                        <x-checkbox id="remember_me" name="remember" class="rounded border-slate-700 bg-slate-900 text-blue-500 focus:ring-blue-500/20" />
                        <span class="ms-2 text-xs font-bold text-slate-500 group-hover:text-slate-300 transition-colors uppercase tracking-tighter">{{ __('Remember me') }}</span>
                    </label>

                    <a href="{{ route('register') }}" class="text-xs font-bold text-slate-400 hover:text-white transition-all uppercase tracking-tighter">
                        {{ __('Sign up here') }}
                    </a>
                </div>

                <div class="pt-4">
                    <button type="submit" :disabled="loading"
                        class="w-full bg-blue-600 hover:bg-blue-500 text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-600/20 transition-all uppercase tracking-[0.2em] text-sm active:scale-95 flex justify-center items-center gap-3">

                        {{-- Spinner --}}
                        <svg x-show="loading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>

                        <span x-text="loading ? 'Validando...' : '{{ __('Log in') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
