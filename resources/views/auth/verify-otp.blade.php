<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat email Anda dengan memasukkan kode 6 digit yang telah kami kirimkan.') }}
    </div>

    <form method="POST" action="{{ route('otp.verify') }}">
        @csrf
        <div>
            <x-input-label for="otp" :value="__('Kode OTP')" />
            <x-text-input id="otp" class="block mt-1 w-full" type="text" name="otp" required autofocus />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <x-primary-button>
                {{ __('Verifikasi') }}
            </x-primary-button>
        </div>
    </form>
    
    <form method="POST" action="{{ route('otp.resend') }}" class="mt-4">
        @csrf
        <button type="submit" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
            {{ __('Kirim ulang kode OTP') }}
        </button>
    </form>
</x-guest-layout>
