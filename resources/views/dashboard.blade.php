<x-app-layout>


    <!-- Modal -->
    <div id="modal-kontrak" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden">
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-2xl max-w-4xl w-full max-h-[80vh] overflow-auto p-8 relative ring-1 ring-gray-300 dark:ring-gray-700">
            <!-- Close Button -->
            <button id="close-modal" aria-label="Close modal" class="absolute top-4 right-5 text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 transition-colors text-3xl font-extrabold focus:outline-none">
                &times;
            </button>

            <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-gray-100"
                data-id="📋 Daftar Kontrak Akan Habis / Lewat"
                data-en="📋 List of Contracts Expiring / Expired">📋 Daftar Kontrak Akan Habis / Lewat</h2>

            <!-- Loading Spinner -->
            <div id="loading-spinner" class="flex justify-center items-center py-16">
                <svg class="animate-spin h-12 w-12 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
            </div>

            <!-- Table -->
            <table id="table-kontrak" class="min-w-full table-auto border-collapse rounded-lg overflow-hidden shadow-lg border border-gray-200 dark:border-gray-700 hidden">
                <thead>
                    <tr class="bg-yellow-100 dark:bg-yellow-700">
                        <th class="border border-yellow-300 dark:border-yellow-600 px-6 py-3 text-left text-yellow-900 dark:text-yellow-100 font-semibold"
                            data-id="Nama" data-en="Name">Nama</th>
                        <th class="border border-yellow-300 dark:border-yellow-600 px-6 py-3 text-left text-yellow-900 dark:text-yellow-100 font-semibold"
                            data-id="Posisi" data-en="Position">Posisi</th>
                        <th class="border border-yellow-300 dark:border-yellow-600 px-6 py-3 text-left text-yellow-900 dark:text-yellow-100 font-semibold"
                            data-id="Departemen" data-en="Department">Departemen</th>
                        <th class="border border-yellow-300 dark:border-yellow-600 px-6 py-3 text-left text-yellow-900 dark:text-yellow-100 font-semibold"
                            data-id="Akhir Kontrak" data-en="Contract End">Akhir Kontrak</th>
                        <th class="border border-yellow-300 dark:border-yellow-600 px-6 py-3 text-left text-yellow-900 dark:text-yellow-100 font-semibold"
                            data-id="Status" data-en="Status">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300"></tbody>
            </table>
        </div>
    </div>


    <div class="pt-12 sm:pt-16 pb-12 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">

            {{-- Welcome Message --}}
            <div data-intro="Ini adalah pesan selamat datang untuk pengguna." data-step="1"
                data-aos="fade-right" data-aos-duration="1000"
                class="bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-600 p-5 sm:p-6 rounded-3xl shadow-2xl text-white flex flex-col sm:flex-row items-center justify-between gap-6 text-center sm:text-left transition-transform duration-300 ease-in-out hover:scale-[1.02] sm:hover:scale-105 hover:shadow-2xl hover:brightness-110">

                {{-- Kiri: Foto Profile --}}
                <div class="flex-shrink-0 rounded-2xl sm:rounded-full overflow-hidden border-4 border-white shadow-lg ring-2 ring-indigo-400 transition-transform duration-500 ease-in-out hover:scale-110 hover:shadow-xl hover:rotate-[10deg]">
                    @php
                    $photoBaseUrl = 'http://10.1.4.100/interbat';

                    $dashEmp = Auth::user()->employee;
                    $employeePhoto = $dashEmp?->photo_path;
                    $applicantPhoto = $dashEmp?->applicant?->appPhoto;

                    if ($employeePhoto) {
                    $photoUrl = $photoBaseUrl . '/storage/' . $employeePhoto;
                    } elseif ($applicantPhoto) {
                    $photoUrl = $photoBaseUrl . '/' . $applicantPhoto;
                    } else {
                    $photoUrl = asset('images/default-avatar.png');
                    }

                    // Background foto (hanya untuk foto karyawan yang transparan)
                    $photoBgStyle = '';
                    if ($employeePhoto) {
                    if (!empty($dashEmp->photo_bg_path)) {
                    $photoBgStyle = "background-image:url('" . $photoBaseUrl . '/storage/' . $dashEmp->photo_bg_path . "');background-size:cover;background-position:center;";
                    } elseif (!empty($dashEmp->photo_bg_color) && preg_match('/^#[0-9a-fA-F]{6}$/', $dashEmp->photo_bg_color)) {
                    $photoBgStyle = 'background-color:' . $dashEmp->photo_bg_color . ';';
                    }
                    }

                    $lastLogin = Auth::user()->last_login_at ? \Carbon\Carbon::parse(Auth::user()->last_login_at) : null;
                    @endphp
                    <img src="{{ $photoUrl }}"
                        alt="Foto Profil"
                        style="object-position: top; {{ $photoBgStyle }}"
                        class="object-cover bg-white w-20 h-28 sm:w-24 sm:h-32 mx-auto" />
                </div>

                {{-- Tengah: Teks --}}
                <div class="flex-1 w-full transition-colors duration-300 ease-in-out hover:text-indigo-200">
                    <p class="text-xl sm:text-2xl font-semibold tracking-wide transition-transform duration-300 ease-in-out sm:hover:translate-x-2">
                        <span data-id="Hai," data-en="Hi,">Hai,</span>
                        {{ Auth::user()->name }} 👋
                    </p>
                    <p class="text-sm sm:text-base opacity-90 mt-1 transition-opacity duration-300 ease-in-out hover:opacity-100"
                        data-id="Selamat datang kembali! Semangat kerja ya 💪"
                        data-en="Welcome back! Keep up the great work 💪">
                        Selamat datang kembali! Semangat kerja ya 💪
                    </p>

                    {{-- Total Cuti --}}
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 text-xs sm:text-sm">
                        <div class="bg-white/20 px-4 py-2.5 rounded-xl shadow-md backdrop-blur-md text-center">
                            🗓️ <span class="font-semibold" data-id="Cuti Tahunan" data-en="Annual Leave">Cuti Tahunan</span><br>
                            <span class="font-bold text-sm sm:text-base">
                                <span id="cuti-tahunan">0/0</span>
                                <span id="cuti-tahunan-unit" data-id="Hari" data-en="Days">Hari</span>
                            </span>
                        </div>
                        <div class="bg-white/20 px-4 py-2.5 rounded-xl shadow-md backdrop-blur-md text-center">
                            📆 <span class="font-semibold" data-id="Cuti Setahun (I00)" data-en="Yearly Leave (I00)">Cuti Setahun (I00)</span><br>
                            <span class="font-bold text-sm sm:text-base">
                                <span id="cuti-i00">0/0</span>
                                <span id="cuti-i00-unit" data-id="Hari" data-en="Days">Hari</span>
                            </span>
                        </div>

                        <!-- <div class="bg-white/20 px-4 py-2 rounded-xl shadow-md backdrop-blur-md text-center">
                            🤒 <span class="font-semibold">Cuti Sakit</span><br>
                            <span class="font-bold">6 Hari</span>
                        </div>
                        <div class="bg-white/20 px-4 py-2 rounded-xl shadow-md backdrop-blur-md text-center">
                            👶 <span class="font-semibold">Cuti Melahirkan</span><br>
                            <span class="font-bold">90 Hari</span>
                        </div> -->

                    </div>
                </div>


                {{-- Kanan: Icon Jam --}}
                <div class="hidden sm:block opacity-40 transition-opacity duration-300 ease-in-out hover:opacity-70 hover:scale-110 shrink-0">
                    <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
            </div>

            {{-- Modern Info Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">

                {{-- Position --}}
                <div data-intro="Menampilkan jabatan kamu di perusahaan." data-step="2" data-aos="zoom-in"
                    class="group relative overflow-hidden bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-500/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10 flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate"
                                data-id="Jabatan" data-en="Position">
                                Jabatan
                            </p>
                            <h3 class="mt-2 text-xl sm:text-2xl font-bold text-slate-900 dark:text-white break-words">
                                {{ Auth::user()->position->posiNama ?? '-' }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Department --}}
                <div data-aos="zoom-in" data-aos-delay="150"
                    class="group relative overflow-hidden bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10 flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate"
                                data-id="Departemen" data-en="Department">
                                Departemen
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @if(Auth::user()->employee?->department)
                                <span class="px-2.5 py-1 rounded-xl bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300 text-xs sm:text-sm font-medium inline-block truncate max-w-full">
                                    {{ Auth::user()->employee->department->depNama }}
                                </span>
                                @endif

                                @if(Auth::user()->employee?->workunit)
                                <span class="px-2.5 py-1 rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300 text-xs sm:text-sm font-medium inline-block truncate max-w-full">
                                    {{ Auth::user()->employee->workunit->woruNama }}
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l8-4 8 4v14M9 9h.01M9 13h.01M9 17h.01M15 9h.01M15 13h.01M15 17h.01" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Last Login --}}
                <div data-aos="zoom-in" data-aos-delay="300"
                    class="group relative overflow-hidden bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 sm:col-span-2 md:col-span-1">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-amber-500/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10 flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate"
                                data-id="Login Terakhir" data-en="Last Login">
                                Login Terakhir
                            </p>
                            @if($lastLogin)
                            @php
                            $dateId = $lastLogin->copy()->locale('id')->translatedFormat('d M Y');
                            $dateEn = $lastLogin->copy()->locale('en')->translatedFormat('d M Y');
                            @endphp
                            <h3 class="mt-2 text-lg sm:text-xl font-bold text-slate-900 dark:text-white truncate"
                                data-id="{{ $dateId }}" data-en="{{ $dateEn }}">
                                {{ $dateId }}
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                                {{ $lastLogin->format('H:i') }}
                            </p>
                            @else
                            <h3 class="mt-2 text-lg sm:text-xl font-bold text-slate-900 dark:text-white truncate">-</h3>
                            @endif
                        </div>
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 sm:w-7 sm:h-7 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="2"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Akses Cepat --}}
            <div data-intro="Tombol cepat untuk akses." data-step="3" data-aos="fade-up" data-aos-duration="800"
                class="bg-white dark:bg-gray-800 rounded-3xl p-5 sm:p-8 shadow-lg">
                <h3 class="text-lg sm:text-xl font-semibold text-gray-900 dark:text-white mb-5 sm:mb-6 flex items-center gap-2">
                    <span>⚡</span>
                    <span data-id="Akses Cepat" data-en="Quick Access">Akses Cepat</span>
                </h3>

                <div class="flex flex-wrap gap-3 sm:gap-4">

                    <a href="{{ route('profile.edit') }}"
                        class="inline-flex items-center gap-2 bg-indigo-600 text-white font-semibold px-4 py-2 sm:px-5 sm:py-2.5 rounded-full shadow-md hover:bg-indigo-500 transition duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-1 active:scale-95 text-xs sm:text-sm">
                        <span>✏️</span>
                        <span data-id="Edit Profil" data-en="Edit Profile">Edit Profil</span>
                    </a>

                    <button id="btn-quotes"
                        class="inline-flex items-center gap-2 bg-purple-600 text-white font-semibold px-4 py-2 sm:px-5 sm:py-2.5 rounded-full shadow-md hover:bg-purple-500 transition duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-purple-400 focus:ring-offset-1 active:scale-95 text-xs sm:text-sm">
                        <span>✨</span>
                        <span data-id="Kutipan Hari Ini" data-en="Quote of the Day">Kutipan Hari Ini</span>
                    </button>

                    {{-- Sisa Cuti All Departemen --}}
                    <button type="button" id="btnCutiDepartemen"
                        class="inline-flex items-center gap-2 bg-yellow-400 text-yellow-950 font-semibold px-4 py-2 sm:px-5 sm:py-2.5 rounded-full shadow-md hover:bg-yellow-500 transition duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-1 active:scale-95 text-xs sm:text-sm">
                        <span>🗓️</span>
                        <span data-id="Cuti Departemen" data-en="Department Leave">Cuti Departemen</span>
                    </button>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>

                </div>
            </div>


        </div>
    </div>

    <div id="modal-quotes" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden">
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-2xl max-w-xl w-full p-8 relative animate-[fadeIn_.3s_ease] ring-1 ring-gray-300 dark:ring-gray-700">

            <!-- Close -->
            <button id="close-quotes" class="absolute top-4 right-5 text-gray-400 hover:text-gray-200 text-3xl font-extrabold">&times;</button>

            <!-- Title -->
            <h2 class="text-2xl font-bold mb-4 text-purple-700 dark:text-purple-300 text-center"
                data-id="✨ Kutipan Hari Ini" data-en="✨ Quote of The Day">
                ✨ Kutipan Hari Ini
            </h2>

            <!-- Loading -->
            <div id="loading-quote" class="flex justify-center py-6">
                <svg class="animate-spin h-10 w-10 text-purple-500" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
            </div>

            <!-- Content -->
            <div id="quote-content" class="hidden text-center">
                <p id="quote-text" class="text-lg text-gray-800 dark:text-gray-200 italic"></p>
                <p id="quote-translation" class="text-md text-gray-700 dark:text-gray-300 mt-3"></p>
                <p id="quote-author" class="mt-4 text-gray-500 dark:text-gray-400 font-semibold"></p>

            </div>
        </div>
    </div>


    <!-- Modal Background & Container -->
    <div id="cutiModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden">
        <!-- Modal Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-11/12 md:w-3/4 max-h-[80vh] overflow-y-auto shadow-xl transform transition-transform duration-300 scale-95">

            <!-- Header -->
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white"
                    data-id="Detail Sisa Cuti Pegawai" data-en="Employee Leave Balance Details">Detail Sisa Cuti Pegawai</h2>
                <button id="closeCutiModal" class="text-gray-500 hover:text-gray-900 dark:hover:text-white text-xl font-bold">✕</button>
            </div>

            <!-- Content -->
            <div id="cutiList" class="space-y-2 text-gray-700 dark:text-gray-300">
                <p class="text-gray-500 dark:text-gray-400" data-id="Memuat data..." data-en="Loading data...">Memuat data...</p>
            </div>

        </div>
    </div>

    <!-- AOS Initialization -->
    <!-- Run Intro Once -->
    <script>
        // Helper terjemahan untuk teks dinamis (mengikuti bahasa di localStorage 'app_lang')
        function t(id, en) {
            let lang = window.appLang;
            if (!lang) {
                try {
                    lang = localStorage.getItem('app_lang');
                } catch (e) {}
            }
            return lang === 'en' ? en : id;
        }

        // $(document).ready(function() {
        //     const introKey = "intro_shown_dashboard_v1"; // versi bisa diubah untuk testing ulang
        //     if (!localStorage.getItem(introKey)) {
        //         introJs().start();
        //         localStorage.setItem(introKey, "true");
        //     }
        // });

        $(document).ready(function() {

            // Cuti Tahunan + Cuti Setahun (I00)
            $.ajax({
                url: '../interbat/api/cuti-tahunan', // endpoint kamu
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    // response = { total, terpakai, i00_total, i00_terpakai }
                    let total = response.total ?? 0;
                    let terpakai = response.terpakai ?? 0;

                    // Unit ("Hari"/"Days") ada di span terpisah supaya ikut terjemahan
                    $('#cuti-tahunan').text(`${terpakai}/${total}`);
                    $('#cuti-i00').text(`${response.i00_terpakai ?? 0}/${response.i00_total ?? 2}`);
                    $('#cuti-tahunan-unit, #cuti-i00-unit').removeClass('hidden');
                },
                error: function(xhr, status, error) {
                    console.log(error);
                    $('#cuti-tahunan').text('-');
                    $('#cuti-i00').text('-');
                    $('#cuti-tahunan-unit, #cuti-i00-unit').addClass('hidden');
                }
            });

            $('#btnCutiDepartemen').click(function() {
                $('#cutiModal').removeClass('hidden');

                // Tambahkan spinner loading
                $('#cutiList').html(`
                    <div class="flex justify-center py-8">
                        <svg class="animate-spin h-8 w-8 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 00-8 8h4l-3 3 3 3h-4z"></path>
                        </svg>
                    </div>
                `);

                $.ajax({
                    url: 'api/cuti/all-dept',
                    method: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (data.length === 0) {
                            $('#cutiList').html('<p class="text-gray-500 dark:text-gray-400 text-center py-4">' +
                                t('Tidak ada data pegawai.', 'No employee data.') + '</p>');
                            return;
                        }

                        // Badge warna berdasarkan sisa cuti
                        const badge = (terpakai, total) => {
                            const sisa = total - terpakai;
                            return sisa <= 0 ? 'bg-red-500 text-white' :
                                sisa <= 2 ? 'bg-yellow-400 text-black' :
                                'bg-green-500 text-white';
                        };

                        let html = '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
                        data.forEach(emp => {
                            const i00Terpakai = emp.i00_terpakai ?? 0;
                            const i00Total = emp.i00_total ?? 2;

                            html += `
                                <div class="p-4 bg-blue-100 dark:bg-blue-700 rounded-xl shadow hover:bg-blue-200 dark:hover:bg-blue-600 transition-colors duration-200 space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="font-medium text-gray-900 dark:text-white">${emp.name}</span>
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold ${badge(emp.terpakai, emp.total)}">${emp.terpakai} / ${emp.total}</span>
                                    </div>
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-gray-700 dark:text-gray-200">${t('Cuti Setahun (I00)', 'Yearly Leave (I00)')}</span>
                                        <span class="px-3 py-1 rounded-full font-semibold ${badge(i00Terpakai, i00Total)}">${i00Terpakai} / ${i00Total}</span>
                                    </div>
                                </div>
                            `;
                        });

                        html += '</div>';

                        $('#cutiList').html(html);
                    },
                    error: function() {
                        $('#cutiList').html('<p class="text-red-500 text-center py-4">' +
                            t('Gagal memuat data.', 'Failed to load data.') + '</p>');
                    }
                });
            });
            // Tutup modal
            $('#closeCutiModal').click(function() {
                $('#cutiModal').addClass('hidden');
            });

            $('#btn-kontrak').click(function() {
                $('#modal-kontrak').removeClass('hidden');
                $('#table-kontrak').addClass('hidden');
                $('#loading-spinner').removeClass('hidden');

            });

            $('#close-modal').click(function() {
                $('#modal-kontrak').addClass('hidden');
                if ($.fn.DataTable.isDataTable('#table-kontrak')) {
                    $('#table-kontrak').DataTable().clear().destroy();
                }
                $('#table-kontrak tbody').empty();
            });

            $('#modal-kontrak').click(function(e) {
                if (e.target === this) {
                    $('#close-modal').click();
                }
            });

            $('#btn-quotes').click(function() {
                $('#modal-quotes').removeClass('hidden');
                $('#quote-content').addClass('hidden');
                $('#loading-quote').removeClass('hidden');

                $.ajax({
                    url: "{{ route('quote.get') }}",
                    method: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#quote-text').text(data.quoteText);

                        // Terjemahan quote hanya ditampilkan saat bahasa Indonesia
                        if (t('id', 'en') === 'id' && data.quoteTranslation) {
                            $('#quote-translation').text(data.quoteTranslation).removeClass('hidden');
                        } else {
                            $('#quote-translation').text('').addClass('hidden');
                        }

                        $('#quote-author').text("— " + data.quoteAuthor);

                        $('#loading-quote').addClass('hidden');
                        $('#quote-content').removeClass('hidden');
                    },

                    error: function() {
                        $('#quote-text').text(t('Gagal memuat quote.', 'Failed to load quote.'));
                        $('#quote-translation').text('').addClass('hidden');
                        $('#quote-author').text("");
                        $('#loading-quote').addClass('hidden');
                        $('#quote-content').removeClass('hidden');
                    }
                });
            });

            $('#close-quotes').click(function() {
                $('#modal-quotes').addClass('hidden');
            });

            $('#modal-quotes').click(function(e) {
                if (e.target === this) $('#close-quotes').click();
            });
        });
    </script>

    {{-- ===== Animasi modern dashboard (hanya tampilan) ===== --}}
    <style>
        :root {
            --dx-ease: cubic-bezier(.22, 1, .36, 1);
            --dx-spring: cubic-bezier(.34, 1.56, .64, 1);
        }

        /* Progress bar scroll */
        #dxProgress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 100%;
            transform-origin: left;
            transform: scaleX(0);
            background: linear-gradient(90deg, #6366f1, #06b6d4, #10b981);
            z-index: 45;
            pointer-events: none;
        }

        /* Kartu selamat datang: aurora + spotlight */
        .dx-hero {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            background-image: linear-gradient(120deg, #4f46e5, #2563eb, #0891b2, #7c3aed, #4f46e5) !important;
            background-size: 300% 300%;
            animation: dxAurora 14s ease infinite;
        }

        .dx-hero::before,
        .dx-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
        }

        .dx-hero::before {
            inset: -40%;
            background:
                radial-gradient(circle at 25% 35%, rgba(255, 255, 255, .22), transparent 18%),
                radial-gradient(circle at 75% 60%, rgba(103, 232, 249, .28), transparent 20%),
                radial-gradient(circle at 55% 25%, rgba(216, 180, 254, .25), transparent 16%);
            animation: dxBlob 11s ease-in-out infinite alternate;
        }

        .dx-hero::after {
            background: radial-gradient(320px circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, .22), transparent 65%);
            opacity: 0;
            transition: opacity .35s ease;
        }

        .dx-hero:hover::after {
            opacity: 1;
        }

        @keyframes dxAurora {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes dxBlob {
            from {
                transform: translate(-4%, -3%) rotate(0deg);
            }

            to {
                transform: translate(5%, 4%) rotate(12deg);
            }
        }

        .dx-wave {
            display: inline-block;
            transform-origin: 70% 70%;
            animation: dxWave 2.8s ease-in-out infinite;
        }

        @keyframes dxWave {

            0%,
            60%,
            100% {
                transform: rotate(0);
            }

            10%,
            30% {
                transform: rotate(16deg);
            }

            20%,
            40% {
                transform: rotate(-10deg);
            }
        }

        .dx-hero svg polyline {
            transform-box: view-box;
            transform-origin: 12px 12px;
            animation: dxSpin 8s linear infinite;
        }

        @keyframes dxSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .dx-pop {
            display: inline-block;
            animation: dxPop .6s var(--dx-spring);
        }

        @keyframes dxPop {
            from {
                opacity: 0;
                transform: scale(.4);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Kartu info: glow mengikuti kursor */
        .ux-card::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%), rgba(99, 102, 241, .16), transparent 65%);
            opacity: 0;
            transition: opacity .3s ease;
        }

        .ux-card:hover::after {
            opacity: 1;
        }

        .ux-card>.absolute.rounded-full {
            animation: dxDrift 6s ease-in-out infinite alternate;
        }

        @keyframes dxDrift {
            to {
                transform: translate(-30px, 24px) scale(1.5);
            }
        }

        .ux-card .shrink-0.rounded-2xl {
            animation: dxFloat 3.6s ease-in-out infinite;
        }

        @keyframes dxFloat {
            50% {
                transform: translateY(-6px);
            }
        }

        /* Tombol Akses Cepat */
        .dx-btn {
            position: relative;
        }

        .dx-btn:hover {
            translate: 0 -3px;
            filter: brightness(1.06) saturate(1.1);
        }

        .dx-in .dx-btn {
            animation: dxBtnIn .55s var(--dx-spring) backwards;
            animation-delay: calc(var(--i) * 60ms);
        }

        @keyframes dxBtnIn {
            from {
                opacity: 0;
                transform: translateY(16px) scale(.8);
            }
        }

        .dx-ripple-box {
            position: absolute;
            inset: 0;
            overflow: hidden;
            border-radius: inherit;
            pointer-events: none;
        }

        .dx-ripple-box::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: -60%;
            width: 40%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .45), transparent);
            transform: skewX(-20deg);
        }

        .dx-btn:hover .dx-ripple-box::before {
            left: 130%;
            transition: left .7s ease;
        }

        .dx-ripple {
            position: absolute;
            border-radius: 9999px;
            background: rgba(255, 255, 255, .55);
            transform: scale(0);
            animation: dxRipple .6s ease-out forwards;
        }

        @keyframes dxRipple {
            to {
                transform: scale(1);
                opacity: 0;
            }
        }

        /* Modal & isi dinamis */
        #modal-kontrak:not(.hidden),
        #modal-quotes:not(.hidden),
        #cutiModal:not(.hidden) {
            animation: dxFade .25s ease;
            backdrop-filter: blur(5px);
        }

        #modal-kontrak:not(.hidden)>div,
        #modal-quotes:not(.hidden)>div,
        #cutiModal:not(.hidden)>div {
            animation: dxModal .45s var(--dx-spring);
        }

        @keyframes dxFade {
            from {
                opacity: 0;
            }
        }

        @keyframes dxModal {
            from {
                opacity: 0;
                translate: 0 36px;
                scale: .92;
            }
        }

        #cutiList .grid>div,
        #quote-content:not(.hidden)>p {
            animation: dxUp .45s var(--dx-ease) backwards;
        }

        #cutiList .grid>div:nth-child(2n),
        #quote-content>p:nth-child(2) {
            animation-delay: .08s;
        }

        #quote-content>p:nth-child(3) {
            animation-delay: .18s;
        }

        @keyframes dxUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .dx-hero,
            .dx-hero *,
            .dx-hero::before,
            .ux-card *,
            .dx-btn,
            .dx-btn *,
            .dx-in .dx-btn,
            #modal-kontrak,
            #modal-kontrak>div,
            #modal-quotes,
            #modal-quotes>div,
            #cutiModal,
            #cutiModal>div,
            #cutiList .grid>div,
            #quote-content>p {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>

    <div id="dxProgress" aria-hidden="true"></div>

    <script>
        (function() {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

            const hero = document.querySelector('[data-step="1"]');
            if (!hero) return;
            const root = hero.parentElement;
            hero.classList.add('dx-hero');

            // Posisi kursor untuk efek cahaya
            function trackPointer(el, e) {
                const r = el.getBoundingClientRect();
                const x = e.clientX - r.left;
                const y = e.clientY - r.top;
                el.style.setProperty('--mx', x + 'px');
                el.style.setProperty('--my', y + 'px');
                return {
                    x: x / r.width - .5,
                    y: y / r.height - .5
                };
            }
            hero.addEventListener('pointermove', e => trackPointer(hero, e));

            // Tangan melambai
            hero.querySelectorAll('p').forEach(p => {
                Array.from(p.childNodes).forEach(node => {
                    if (node.nodeType !== 3 || !node.textContent.includes('👋')) return;
                    const wave = document.createElement('span');
                    wave.className = 'dx-wave';
                    wave.textContent = '👋';
                    node.textContent = node.textContent.replace('👋', '');
                    node.after(wave);
                });
            });

            // Angka cuti "pop" saat data AJAX masuk (Cuti Tahunan & I00)
            ['cuti-tahunan', 'cuti-i00'].forEach(function(id) {
                const el = document.getElementById(id);
                if (!el) return;
                new MutationObserver(() => {
                    el.classList.remove('dx-pop');
                    void el.offsetWidth;
                    el.classList.add('dx-pop');
                }).observe(el, {
                    childList: true
                });
            });

            // Kartu Jabatan / Departemen / Login: tilt 3D
            root.querySelectorAll('.group.relative.overflow-hidden').forEach(card => {
                card.classList.add('ux-card');
                if (reduce || !finePointer) return;

                card.addEventListener('pointermove', e => {
                    const p = trackPointer(card, e);
                    card.style.transition = 'transform .12s ease-out, box-shadow .3s ease';
                    card.style.transitionDelay = '0s';
                    card.style.transform = `perspective(800px) rotateX(${-p.y * 7}deg) rotateY(${p.x * 7}deg) translateY(-4px)`;
                });
                card.addEventListener('pointerleave', () => {
                    card.style.transform = '';
                    card.style.transition = '';
                    card.style.transitionDelay = '';
                });
            });

            // Tombol Akses Cepat: masuk berurutan + ripple
            const quick = root.querySelector('[data-step="3"]');
            if (quick) {
                quick.querySelectorAll('button, a').forEach((btn, i) => {
                    btn.classList.add('dx-btn');
                    btn.style.setProperty('--i', i);

                    const box = document.createElement('span');
                    box.className = 'dx-ripple-box';
                    box.setAttribute('aria-hidden', 'true');
                    btn.appendChild(box);

                    btn.addEventListener('pointerdown', e => {
                        if (reduce) return;
                        const r = btn.getBoundingClientRect();
                        const size = Math.max(r.width, r.height) * 2;
                        const dot = document.createElement('span');
                        dot.className = 'dx-ripple';
                        dot.style.width = dot.style.height = size + 'px';
                        dot.style.left = (e.clientX - r.left - size / 2) + 'px';
                        dot.style.top = (e.clientY - r.top - size / 2) + 'px';
                        box.appendChild(dot);
                        setTimeout(() => dot.remove(), 650);
                    });
                });

                if ('IntersectionObserver' in window && !reduce) {
                    const io = new IntersectionObserver(entries => {
                        entries.forEach(entry => {
                            if (!entry.isIntersecting) return;
                            entry.target.classList.add('dx-in');
                            io.unobserve(entry.target);
                        });
                    }, {
                        threshold: .12
                    });
                    io.observe(quick);
                }
            }

            // Progress bar scroll
            const bar = document.getElementById('dxProgress');

            function onScroll() {
                const max = document.documentElement.scrollHeight - window.innerHeight;
                bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(window.scrollY / max, 1) : 0) + ')';
            }
            window.addEventListener('scroll', onScroll, {
                passive: true
            });
            window.addEventListener('resize', onScroll);
            onScroll();
        })();
    </script>
</x-app-layout>