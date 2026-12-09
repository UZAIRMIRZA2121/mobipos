<x-guest-layout>
    <div class="text-center mb-6">
        <h1 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ __('Activate MobiPOS') }}</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('This copy of MobiPOS needs a license key for this computer.') }}
        </p>
    </div>

    @if (! empty($state['reason']))
        <div class="mb-4 rounded-md bg-red-50 dark:bg-red-900/30 p-3 text-sm text-red-700 dark:text-red-300">
            {{ $state['reason'] }}
        </div>
    @elseif ($state['valid'])
        <div class="mb-4 rounded-md bg-green-50 dark:bg-green-900/30 p-3 text-sm text-green-700 dark:text-green-300">
            {{ __('Licensed to') }} <strong>{{ $state['name'] }}</strong>
            &middot; {{ $state['expires'] ? __('valid until') . ' ' . $state['expires'] : __('lifetime license') }}
        </div>
    @endif

    <div class="mb-5">
        <x-input-label :value="__('Step 1 — Send this Machine ID to your vendor')" />
        <div class="mt-1 flex items-stretch gap-2">
            <input id="machine-id" type="text" readonly value="{{ $machineId }}"
                   class="block w-full font-mono text-lg tracking-wider text-center border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 rounded-md shadow-sm" />
            <button type="button" id="copy-btn"
                    class="px-3 rounded-md bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 text-sm font-semibold"
                    onclick="navigator.clipboard.writeText(document.getElementById('machine-id').value).then(() => { this.textContent = '{{ __('Copied') }}'; })">
                {{ __('Copy') }}
            </button>
        </div>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            {{ __('WhatsApp support:') }} <strong>03086452242</strong>
        </p>
    </div>

    <form method="POST" action="{{ route('license.activate') }}">
        @csrf

        <div>
            <x-input-label for="license_key" :value="__('Step 2 — Paste the license key you received')" />
            <textarea id="license_key" name="license_key" rows="5" required
                      class="block mt-1 w-full font-mono text-xs border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('license_key') }}</textarea>
            <x-input-error :messages="$errors->get('license_key')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>{{ __('Activate') }}</x-primary-button>
        </div>
    </form>
</x-guest-layout>
