@php
$fields = [
['current_password', 'update_password_current_password', 'current-password', 'Password saat ini', 'Current password'],
['password', 'update_password_password', 'new-password', 'Password baru', 'New password'],
['password_confirmation', 'update_password_password_confirmation', 'new-password', 'Ulangi password baru', 'Confirm new password'],
];
@endphp

<section>
    <form method="post" action="{{ route('password.update') }}" class="max-w-md space-y-5">
        @csrf
        @method('put')

        @foreach($fields as [$name, $id, $autocomplete, $labelId, $labelEn])
        <div x-data="{ show: false }">
            <label for="{{ $id }}" class="block text-sm font-medium text-slate-700 dark:text-slate-200"
                data-id="{{ $labelId }}" data-en="{{ $labelEn }}">{{ $labelId }}</label>

            <div class="relative mt-1.5">
                <input id="{{ $id }}" name="{{ $name }}" type="password" :type="show ? 'text' : 'password'"
                    autocomplete="{{ $autocomplete }}" required
                    class="block w-full rounded-xl border-slate-300 bg-white py-2.5 pl-3.5 pr-11 text-sm text-slate-900 transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 dark:border-slate-600 dark:bg-slate-900 dark:text-white">

                <button type="button" @click="show = !show"
                    :aria-pressed="show.toString()"
                    aria-label="Tampilkan password"
                    data-id-title="Tampilkan / sembunyikan" data-en-title="Show / hide"
                    class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-xl text-slate-400 hover:text-slate-700 focus-visible:ring-2 focus-visible:ring-blue-500 dark:hover:text-slate-200">
                    <span x-show="!show"><i class="fas fa-eye" aria-hidden="true"></i></span>
                    <span x-show="show" style="display: none"><i class="fas fa-eye-slash" aria-hidden="true"></i></span>
                </button>
            </div>

            <x-input-error :messages="$errors->updatePassword->get($name)" class="mt-2" />
        </div>
        @endforeach

        <div class="flex flex-wrap items-center gap-4 pt-2">
            <button type="submit"
                class="w-full rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-800 sm:w-auto"
                data-id="Simpan password" data-en="Save password">Simpan password</button>

            @if (session('status') === 'password-updated')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)"
                role="status" class="text-sm font-medium text-emerald-600 dark:text-emerald-400"
                data-id="Password tersimpan." data-en="Password saved.">Password tersimpan.</p>
            @endif
        </div>
    </form>
</section>