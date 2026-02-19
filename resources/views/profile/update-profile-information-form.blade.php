<x-form-section submit="updateProfileInformation">
    <x-slot name="title">
        <span class="text-white font-black italic uppercase tracking-tighter text-2xl">
            {{ __('Profile Information') }}
        </span>
    </x-slot>

    <x-slot name="description">
        <span class="text-slate-500 font-medium">
            {{ __('Update your account\'s profile information and email address.') }}
        </span>
    </x-slot>

    <x-slot name="form">
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{photoName: null, photoPreview: null}" class="col-span-6 sm:col-span-4 space-y-4">
                <input type="file" id="photo" class="hidden"
                            wire:model.live="photo"
                            x-ref="photo"
                            x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                            " />

                <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">{{ __('Photo') }}</label>

                <div class="flex items-center gap-6">
                    <div x-show="! photoPreview" class="relative">
                        <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}" class="rounded-2xl size-24 object-cover border-2 border-slate-700 shadow-2xl">
                    </div>

                    <div x-show="photoPreview" style="display: none;">
                        <span class="block rounded-2xl size-24 bg-cover bg-no-repeat bg-center border-2 border-blue-500 shadow-lg shadow-blue-500/20"
                              x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                        </span>
                    </div>

                    <div class="flex flex-col gap-2">
                        <button type="button"
                                class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-black px-4 py-2 rounded-xl border border-slate-700 transition-all"
                                x-on:click="$refs.photo.click()">
                            {{ __('Select A New Photo') }}
                        </button>

                        @if ($this->user->profile_photo_path)
                            <button type="button"
                                    class="bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white text-xs font-black px-4 py-2 rounded-xl border border-red-500/20 transition-all"
                                    wire:click="deleteProfilePhoto">
                                {{ __('Remove Photo') }}
                            </button>
                        @endif
                    </div>
                </div>

                <x-input-error for="photo" class="mt-2" />
            </div>
        @endif

        <div class="col-span-6 sm:col-span-4 space-y-2">
            <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">{{ __('Name') }}</label>
            <input id="name" type="text"
                   class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 focus:ring-0 outline-none transition-all shadow-inner"
                   wire:model="state.name" required autocomplete="name" />
            <x-input-error for="name" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4 space-y-2">
            <label class="text-xs font-black text-slate-500 uppercase tracking-widest ml-1">{{ __('Email') }}</label>
            <input id="email" type="email"
                   class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl p-4 text-white focus:border-blue-500 focus:ring-0 outline-none transition-all shadow-inner"
                   wire:model="state.email" required autocomplete="username" />
            <x-input-error for="email" class="mt-2" />

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                <p class="text-sm mt-2 text-slate-400">
                    {{ __('Your email address is unverified.') }}
                    <button type="button" class="underline text-blue-400 hover:text-blue-300 font-bold" wire:click.prevent="sendEmailVerification">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </p>
            @endif
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="me-3 text-emerald-400 font-bold" on="saved">
            {{ __('Saved.') }}
        </x-action-message>

        <button wire:loading.attr="disabled" wire:target="photo"
                class="bg-blue-600 hover:bg-blue-500 text-white font-black px-8 py-3 rounded-2xl shadow-xl shadow-blue-600/20 transition-all uppercase tracking-widest text-sm">
            {{ __('Save') }}
        </button>
    </x-slot>
</x-form-section>
