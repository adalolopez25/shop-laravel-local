<div>
    <x-form-section submit="createApiToken">
        <x-slot name="title">
            <span class="text-white font-black italic uppercase tracking-tighter text-xl">{{ __('Create API Token') }}</span>
        </x-slot>

        <x-slot name="description">
            <span class="text-slate-500">{{ __('API tokens allow third-party services to authenticate with our application on your behalf.') }}</span>
        </x-slot>

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4 space-y-2">
                <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">{{ __('Token Name') }}</label>
                <input id="name" type="text"
                       class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 focus:ring-0 outline-none transition-all shadow-inner"
                       wire:model="createApiTokenForm.name" autofocus />
                <x-input-error for="name" class="mt-2" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasPermissions())
                <div class="col-span-6">
                    <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">{{ __('Permissions') }}</label>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach (Laravel\Jetstream\Jetstream::$permissions as $permission)
                            <label class="flex items-center group cursor-pointer">
                                <x-checkbox wire:model="createApiTokenForm.permissions" :value="$permission" class="rounded border-slate-700 bg-slate-900 text-blue-500 focus:ring-blue-500/20" />
                                <span class="ms-3 text-sm text-slate-400 group-hover:text-white transition-colors">{{ $permission }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </x-slot>

        <x-slot name="actions">
            <x-action-message class="me-3 text-emerald-400 font-bold" on="created">
                {{ __('Created.') }}
            </x-action-message>

            <button class="bg-blue-600 hover:bg-blue-500 text-white font-black px-8 py-3 rounded-2xl shadow-xl shadow-blue-600/20 transition-all uppercase tracking-widest text-sm">
                {{ __('Create') }}
            </button>
        </x-slot>
    </x-form-section>

    @if ($this->user->tokens->isNotEmpty())
        <div class="border-t border-slate-700/50 my-10"></div>

        <div class="mt-10 sm:mt-0">
            <x-action-section>
                <x-slot name="title">
                    <span class="text-white font-black italic uppercase tracking-tighter text-xl">{{ __('Manage API Tokens') }}</span>
                </x-slot>

                <x-slot name="description">
                    <span class="text-slate-500">{{ __('You may delete any of your existing tokens if they are no longer needed.') }}</span>
                </x-slot>

                <x-slot name="content">
                    <div class="space-y-6">
                        @foreach ($this->user->tokens->sortBy('name') as $token)
                            <div class="flex items-center justify-between bg-slate-900/30 p-4 rounded-2xl border border-slate-700/30">
                                <div class="break-all text-white font-medium">
                                    {{ $token->name }}
                                </div>

                                <div class="flex items-center ms-2">
                                    @if ($token->last_used_at)
                                        <div class="text-xs text-slate-500 uppercase tracking-tighter">
                                            {{ __('Last used') }} {{ $token->last_used_at->diffForHumans() }}
                                        </div>
                                    @endif

                                    @if (Laravel\Jetstream\Jetstream::hasPermissions())
                                        <button class="cursor-pointer ms-6 text-xs font-bold text-blue-400 hover:text-blue-300 uppercase" wire:click="manageApiTokenPermissions({{ $token->id }})">
                                            {{ __('Permissions') }}
                                        </button>
                                    @endif

                                    <button class="cursor-pointer ms-6 text-xs font-bold text-red-400 hover:text-red-300 uppercase" wire:click="confirmApiTokenDeletion({{ $token->id }})">
                                        {{ __('Delete') }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-slot>
            </x-action-section>
        </div>
    @endif
</div>
