<nav class="backdrop-blur-md bg-slate-900/50 sticky top-0 z-50 border-b border-white/10">
    <div class="flex items-center justify-between px-6 py-4">

        <x-atoms.logo />

        <ul class="flex gap-8 items-center mr-10">
            @auth
                <li>
                    <a href="{{ route('dashboard') }}"
                        class="{{ request()->is('dashboard') ? 'text-blue-400' : 'text-slate-300' }} hover:text-blue-400 transition font-medium">
                        Dashboard
                    </a>
                </li>

                <li class="relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button
                                    class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-blue-400 transition">
                                    <img class="h-9 w-9 rounded-full object-cover"
                                        src="{{ Auth::user()->profile_photo_url }}"
                                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=7F9CF5&background=EBF4FF'"
                                        alt="{{ Auth::user()->name }}"
                                        loading="lazy" />
                                </button>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <div class="block px-4 py-2 text-xs text-gray-400 uppercase tracking-widest font-bold">
                                {{ __('Administrar Cuenta') }}
                            </div>

                            <x-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Mi Perfil') }}
                            </x-dropdown-link>

                            <x-dropdown-link href="{{ route('dashboard') }}">
                                {{ __('Dashboard') }}
                            </x-dropdown-link>

                            <div class="border-t border-gray-700"></div>

                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();"
                                    class="text-red-400">
                                    {{ __('Cerrar Sesión') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </li>
            @endauth

            @guest
                <li>
                    <a href="{{ route('login') }}"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-2 rounded-lg transition font-bold uppercase text-xs tracking-widest shadow-lg shadow-blue-600/20">
                        Login
                    </a>
                </li>
            @endguest
        </ul>
    </div>
</nav>
