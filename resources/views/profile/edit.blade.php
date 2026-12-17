<x-app-layout>
    @php
    $user = Auth::user();
    $lastChange = $user->last_password_change
    ? \Carbon\Carbon::parse($user->last_password_change)
    : null;
    // Aturan sama dengan layout: wajib ganti kalau belum pernah atau > 6 bulan
    $mustChange = !$lastChange || $lastChange->lt(now()->subMonths(6));
    @endphp

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">

        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white"
            data-id="Pengaturan" data-en="Settings">Pengaturan</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400"
            data-id="Kelola keamanan dan tampilan akun Anda." data-en="Manage your account security and appearance.">Kelola keamanan dan tampilan akun Anda.</p>

        @if($mustChange)
        <div role="alert" class="mt-6 flex gap-3 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
            <i class="fas fa-triangle-exclamation mt-0.5" aria-hidden="true"></i>
            <p data-id="Ganti password Anda untuk membuka kembali semua menu."
                data-en="Change your password to unlock all menus.">Ganti password Anda untuk membuka kembali semua menu.</p>
        </div>
        @endif

        <section class="mt-8 grid overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800 md:grid-cols-[minmax(0,18rem)_1fr]">

            <div class="border-b border-slate-200 bg-slate-50 p-6 sm:p-8 dark:border-slate-700 dark:bg-slate-900/50 md:border-b-0 md:border-r">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white">
                    <i class="fas fa-lock" aria-hidden="true"></i>
                </div>
                <h2 class="mt-4 text-base font-semibold text-slate-900 dark:text-white"
                    data-id="Password" data-en="Password">Password</h2>
                <p class="mt-1 text-sm leading-relaxed text-slate-500 dark:text-slate-400"
                    data-id="Gunakan password yang panjang, unik, dan tidak dipakai di layanan lain."
                    data-en="Use a long, unique password that you don't use anywhere else.">Gunakan password yang panjang, unik, dan tidak dipakai di layanan lain.</p>

                <dl class="mt-6 text-sm">
                    <dt class="text-slate-500 dark:text-slate-400"
                        data-id="Terakhir diganti" data-en="Last changed">Terakhir diganti</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900 dark:text-white">
                        @if($lastChange)
                        {{ $lastChange->format('d/m/Y') }}
                        @else
                        <span data-id="Belum pernah" data-en="Never">Belum pernah</span>
                        @endif
                    </dd>
                </dl>
            </div>

            <div class="p-6 sm:p-8">
                @include('app1::profile.partials.update-password-form')
            </div>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-700 dark:bg-slate-800">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white"
                data-id="Tampilan" data-en="Appearance">Tampilan</h2>
            <p class="mb-5 mt-1 text-sm text-slate-500 dark:text-slate-400"
                data-id="Pilih tema aplikasi. Perubahan langsung diterapkan."
                data-en="Choose the app theme. Changes apply immediately.">Pilih tema aplikasi. Perubahan langsung diterapkan.</p>
            @include('app1::profile.partials.theme-form')
        </section>
    </div>
</x-app-layout>