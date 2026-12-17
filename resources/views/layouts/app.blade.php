<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ env('APP_URL') }}/images/favicon.ico">

    <!-- Fonts -->
    <!-- <link rel="stylesheet" href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" /> -->

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Include jQuery -->
    <script src="{{ env('APP_URL') }}/assets/js/jquery-3.6.0.min.js"></script>
    <script src="{{ env('APP_URL') }}/assets/js/html2pdf.bundle.min.js"></script>

    <!-- Cropper CSS -->
    <link href="{{ env('APP_URL') }}/assets/css/cropper.min.css" rel="stylesheet" />

    <!-- Cropper JS -->
    <script src="{{ env('APP_URL') }}/assets/js/cropper.min.js"></script>


    <link rel="stylesheet" href="{{ env('APP_URL') }}/assets/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ env('APP_URL') }}/assets/css/all.min.css">
    <script src="{{ env('APP_URL') }}/assets/js/jquery.dataTables.min.js"></script>

    <link rel="stylesheet" href="{{ env('APP_URL') }}/assets/css/select2bootstrap.min.css">
    <link rel="stylesheet" href="{{ env('APP_URL') }}/assets/css/select2rtlbootstrap.min.css">

    <script src="{{ env('APP_URL') }}/assets/js/select2.min.js"></script>

    <script src="{{ env('APP_URL') }}/assets/js/sweetalert2@11.js"></script>

    <link id="dx-theme-light" rel="stylesheet" href="{{ env('APP_URL') }}/assets/css/dx.material.blue.light.css" disabled>
    <link id="dx-theme-dark" rel="stylesheet" href="{{ env('APP_URL') }}/assets/css/dx.material.blue.dark.css" disabled>
    @include('app1::partials.theme-script')
    <!-- CSS -->
    <link rel="stylesheet" href="{{ env('APP_URL') }}/assets/css/summernote-lite.min.css">
    <link rel="stylesheet" href="{{ env('APP_URL') }}/assets/css/aos.css">

    <link rel="stylesheet" href="{{ env('APP_URL') }}/assets/css/bootstrap-clockpicker.min.css">

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="{{ env('APP_URL') }}/assets/css/flatpickr.min.css">

</head>

<style>
    .menu-disabled {
        pointer-events: none;
        cursor: not-allowed !important;
        opacity: 0.5;
    }

    .swal2-container {
        z-index: 20000 !important;
    }

    /* Custom Thin Scrollbar (sidebar) */
    .custom-scrollbar {
        scrollbar-width: thin;
        scrollbar-color: rgba(156, 163, 175, 0.45) transparent;
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(156, 163, 175, 0.45);
        border-radius: 10px;
        transition: background 0.3s ease;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(107, 114, 128, 0.75);
    }

    .dark .custom-scrollbar {
        scrollbar-color: rgba(107, 114, 128, 0.5) transparent;
    }

    .dark .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(107, 114, 128, 0.5);
    }

    .dark .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(156, 163, 175, 0.7);
    }

    /* Global Thin Scrollbar */
    html {
        scrollbar-width: thin;
        scrollbar-color: rgba(107, 114, 128, 0.45) transparent;
    }

    html::-webkit-scrollbar,
    body::-webkit-scrollbar {
        width: 5px;
    }

    html::-webkit-scrollbar-track,
    body::-webkit-scrollbar-track {
        background: transparent;
    }

    html::-webkit-scrollbar-thumb,
    body::-webkit-scrollbar-thumb {
        background: rgba(107, 114, 128, 0.45);
        border-radius: 20px;
    }

    html::-webkit-scrollbar-thumb:hover,
    body::-webkit-scrollbar-thumb:hover {
        background: rgba(75, 85, 99, 0.75);
    }

    .dark {
        scrollbar-color: rgba(156, 163, 175, 0.45) transparent;
    }
</style>

<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900">

    <div class="min-h-screen flex">

        <!-- Sidebar (utama) - ubah id supaya tidak duplikat -->
        @php
        $user = Auth::user();
        $ssoToken = session('sso_token');
        $appsUrl = env('APP_URL') . '/../interbat-main/apps.php'
        . ($ssoToken ? '?token=' . urlencode($ssoToken) : '');
        // Cek last password change > 6 bulan atau belum pernah ganti password
        $mustChangePassword = !$user->last_password_change ||
        \Carbon\Carbon::parse($user->last_password_change)->lt(now()->subMonths(6));

        // Menu disabled jika: belum ganti password ATAU lebih dari 6 bulan
        $menuDisabled = $mustChangePassword;
        @endphp


        <!-- ================= SIDEBAR ================= -->
        <aside
            x-data="{
                collapsed: window.innerWidth < 1024,
                isMobile: window.innerWidth < 1024,
                init() {
                    window.addEventListener('resize', () => {
                        this.isMobile = window.innerWidth < 1024;
                    });
                }
            }"
            :class="collapsed
                ? 'w-[56px] sm:w-[64px] md:w-20 lg:w-24 px-1'
                : 'w-64 sm:w-72 lg:w-80 xl:w-80 px-3 sm:px-4'"
            class="sticky top-0 self-start h-screen shrink-0 z-50
                bg-white dark:bg-gray-900/60 backdrop-blur-lg
                border-r border-white/20 dark:border-gray-800/40
                shadow-[4px_0_30px_rgba(0,0,0,0.02)]
                py-4 sm:py-5 lg:py-6
                transition-all duration-300 ease-in-out
                overflow-y-auto overflow-x-hidden custom-scrollbar
                flex flex-col">

            <!-- Header Logo + Collapse Button -->
            <div class="flex items-center mb-4 lg:mb-5 shrink-0"
                :class="collapsed ? 'justify-center px-0' : 'justify-between px-1 sm:px-2'">

                <a href="{{ route('dashboard') }}" class="transition-all duration-300 transform hover:scale-[1.02]">
                    <!-- Logo Full -->
                    <img x-show="!collapsed" src="{{ env('APP_URL') }}/images/Logo-Interbat.png" alt="Logo"
                        class="h-10 sm:h-12 lg:h-14 xl:h-16 w-auto mix-blend-multiply dark:mix-blend-normal object-contain"
                        x-transition:enter="transition ease-out duration-200">
                    <!-- Logo Mini -->
                    <div x-show="collapsed"
                        class="h-8 w-8 sm:h-9 sm:w-9 flex items-center justify-center bg-white rounded-xl shadow-md overflow-hidden"
                        x-transition:enter="transition ease-out duration-200 delay-100">
                        <img src="{{ env('APP_URL') }}/images/favicon.ico" alt="Logo Mini" class="h-full w-full object-cover">
                    </div>
                </a>

                <button x-show="!collapsed" @click="collapsed = true"
                    class="p-2 rounded-xl bg-white/50 dark:bg-gray-800/50 backdrop-blur-sm border border-gray-200/60 dark:border-gray-700/60 text-gray-500 hover:text-gray-800 dark:hover:text-white hover:bg-white dark:hover:bg-gray-700 shadow-sm transition-all duration-250">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
            </div>

            <!-- Tombol buka sidebar (saat collapsed) -->
            <div x-show="collapsed" x-transition class="flex justify-center mb-3 shrink-0">
                <button type="button" @click="collapsed = false" aria-label="Buka sidebar"
                    class="w-8 h-8 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-md text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <!-- Main Container Content (Menu & Search) -->
            <div class="flex-1 overflow-y-auto overflow-x-hidden pr-1 space-y-5 sm:space-y-6 custom-scrollbar">

                <!-- App Name -->
                <div x-show="!collapsed" class="mb-4 sm:mb-5 px-1 sm:px-2 select-none" x-transition:enter="transition ease-out duration-200">
                    <div class="space-y-1">
                        <h2 class="text-sm sm:text-base font-bold tracking-tight bg-gradient-to-r from-gray-900 to-gray-700 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">
                            Matriks Kompetensi Interbat
                        </h2>
                        <p class="text-[10px] sm:text-[11px] font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500"
                            data-id="Sistem Manajemen Pengembangan & Matriks"
                            data-en="Development & Matriks Management System">
                            Development & Matriks Management System
                        </p>
                    </div>
                    <div class="mt-3 sm:mt-4 h-px bg-gradient-to-r from-gray-200 via-gray-200/30 to-transparent dark:from-gray-700 dark:via-gray-700/30 dark:to-transparent"></div>
                </div>

                <!-- Search Box -->
                <div x-show="!collapsed" class="px-1 sm:px-2" x-transition:enter="transition ease-out duration-200">
                    <div class="relative">
                        <input type="text" id="menuSearch" placeholder="Cari menu..."
                            data-id-placeholder="Cari menu..." data-en-placeholder="Search menu..."
                            class="w-full pl-9 pr-3 py-2 border rounded-xl text-xs text-gray-800 dark:text-gray-200 bg-white/40 dark:bg-gray-800/40 border-gray-200 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all placeholder-gray-400 dark:placeholder-gray-500 shadow-sm"
                            {{ $menuDisabled ? 'disabled' : '' }} />
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 dark:text-gray-500">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                @php
                function menuClickScript($menuId, $route = null, $menuDisabled = false) {
                if ($menuDisabled) return '';
                $url = route('menu.set-active');
                $csrf = csrf_token();
                $fetch = "fetch('{$url}', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{$csrf}'
                },
                body: JSON.stringify({ menu_id: {$menuId} })
                }).then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
                })";
                if ($route) {
                return $fetch . ".then(() => window.location.href = '" . route($route) . "').catch(err => console.error(err));";
                } else {
                return $fetch . ".then(() => window.location.reload()).catch(err => console.error(err));";
                }
                }
                @endphp

                <!-- Menu Navigation -->
                <nav :class="collapsed
                        ? 'h-full flex flex-col items-center space-y-1.5 px-0.5'
                        : 'space-y-1 px-1 sm:px-2'">

                    <!-- Halaman Utama -->
                    <div class="pt-2">
                        <x-nav-link href="{{ url('/') }}"
                            :active="request()->is('/')"
                            title="Dashboard"
                            data-id-title="Dashboard" data-en-title="Dashboard"
                            :class="collapsed ? 'justify-center p-2.5 sm:p-3' : 'px-3 py-2.5'"
                            class="flex items-center gap-3 rounded-xl text-xs font-semibold tracking-wide transition-all duration-200
                                {{ request()->is('/')
                                    ? 'bg-blue-600 text-white shadow-sm shadow-blue-500/20'
                                    : 'text-gray-800 dark:text-white hover:bg-blue-200 dark:hover:bg-gray-600' }}">

                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.75L12 4l9 5.75V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1V9.75z" />
                            </svg>

                            <span x-show="!collapsed" class="truncate text-xs sm:text-sm"
                                data-id="Dashboard" data-en="Home">Dashboard</span>
                        </x-nav-link>
                    </div>

                    @foreach($menus as $menu)
                    @php
                    $isActive = ($menu->id === session('active_menu_id')) || $menu->children->contains(fn($child) => $child->id === session('active_menu_id'));
                    $hasChildren = $menu->children->isNotEmpty();

                    // Label bilingual (fallback ke __($menu->name) jika name_en belum ada / kosong)
                    $menuLabelId = __($menu->name);
                    $menuLabelEn = $menu->name_en ?: $menuLabelId;

                    // Jika sidebar tertutup, klik menu akan membuka sidebar sekaligus dropdown
                    $menuClick = $hasChildren ? "if(collapsed) { collapsed = false; open = true; } else { open = !open; }" : menuClickScript($menu->id, $menu->route, $menuDisabled);

                    $menuHref = $menu->route ? route($menu->route) : '#';

                    $totalChildBadge = $menu->children->sum(function ($child) use ($badgeCountsmenu) {
                    return
                    ($child->id == 50 ? ($badgeCountsmenu['employeeBaru'] ?? 0) : 0) +
                    ($child->route === 'applicant' ? ($badgeCountsmenu['applicantBaru'] ?? 0) : 0) +
                    ($child->route === 'rekap_recruitment' ? ($badgeCountsmenu['rekap_recruitment'] ?? 0) : 0) +
                    ($child->route === 'recruitment_request' ? ($badgeCountsmenu['recruitment_request'] ?? 0) : 0) +
                    ($child->id == 43 ? ($badgeCountsmenu['cutiIzinPending'] ?? 0) : 0) +
                    ($child->id == 44 ? ($badgeCountsmenu['lemburPending'] ?? 0) : 0);
                    });

                    $parentBadge =
                    ($menu->route === 'applicant' ? ($badgeCountsmenu['applicantBaru'] ?? 0) : 0) +
                    ($menu->route === 'rekap_recruitment' ? ($badgeCountsmenu['rekap_recruitment'] ?? 0) : 0) +
                    ($menu->route === 'recruitment_request' ? ($badgeCountsmenu['recruitment_request'] ?? 0) : 0);

                    $totalBadge = $totalChildBadge + $parentBadge;
                    $menuInitial = strtoupper(substr(__($menu->name), 0, 1));
                    @endphp

                    <div class="menu-wrapper" x-data="{ open: @json($isActive) }">

                        <!-- Parent Nav Link -->
                        <x-nav-link href="{{ $menuHref }}"
                            @click.prevent="{{ $menuClick }}"
                            :active="$isActive"
                            title="{{ $menuLabelId }}"
                            data-id-title="{{ $menuLabelId }}" data-en-title="{{ $menuLabelEn }}"
                            :class="collapsed
                                ? 'justify-center w-full h-12'
                                : 'justify-between px-3 py-2.5'"
                            class="parent-menu flex items-center rounded-xl text-xs font-medium tracking-wide transition-all duration-200 group relative
                    {{ $isActive
                        ? 'bg-blue-600 text-white dark:bg-blue-500 font-semibold'
                        : 'text-gray-800 dark:text-white hover:bg-blue-200/50 dark:hover:bg-gray-700/60' }}
                    {{ $menuDisabled ? 'opacity-50 pointer-events-none' : '' }}">

                            <!-- Style saat Terbuka -->
                            <div x-show="!collapsed" class="flex items-center gap-2 sm:gap-3 min-w-0">
                                @if($menu->icon)
                                <i class="fas {{ $menu->icon }} w-4 text-center text-sm shrink-0
                                    {{ $isActive ? 'text-white' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-white' }}"></i>
                                @else
                                <span class="w-1.5 h-1.5 rounded-full transition-colors {{ $isActive ? 'bg-white' : 'bg-gray-400 dark:bg-gray-500 group-hover:bg-gray-600' }}"></span>
                                @endif
                                <span class="menu-text truncate text-xs sm:text-sm"
                                    data-id="{{ $menuLabelId }}"
                                    data-en="{{ $menuLabelEn }}">{{ $menuLabelId }}</span>
                            </div>

                            <!-- Style saat Tertutup (Ikon / Inisial Huruf) -->
                            <div x-show="collapsed" class="flex items-center justify-center w-9 h-9 rounded-xl transition-all
                                {{ $isActive ? 'bg-blue-500 text-white shadow-md shadow-blue-500/30' : 'bg-transparent text-gray-500 dark:text-gray-400 group-hover:bg-gray-100 dark:group-hover:bg-gray-700' }}">
                                @if($menu->icon)
                                <i class="fas {{ $menu->icon }} text-sm"></i>
                                @else
                                <span class="font-bold text-[11px] sm:text-[12px]"
                                    data-id="{{ mb_strtoupper(mb_substr($menuLabelId, 0, 1)) }}"
                                    data-en="{{ mb_strtoupper(mb_substr($menuLabelEn, 0, 1)) }}">{{ $menuInitial }}</span>
                                @endif
                            </div>

                            <!-- Badge / Arrow saat Terbuka -->
                            <div x-show="!collapsed" class="flex items-center gap-2 shrink-0">
                                @if($totalBadge > 0)
                                <span class="inline-flex items-center justify-center bg-red-600 text-white text-[10px] font-bold px-1.5 min-w-[18px] h-[18px] rounded-full shadow-sm">
                                    {{ $totalBadge }}
                                </span>
                                @endif

                                @if($hasChildren)
                                <svg :class="{ 'rotate-180 text-blue-500': open }"
                                    class="w-3.5 h-3.5 text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-200 transition-transform duration-200"
                                    fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                                @endif
                            </div>

                            <!-- Ping Dot Badge saat Tertutup -->
                            <span x-show="collapsed && @json($totalBadge > 0)" class="absolute top-0 right-0 translate-x-1 -translate-y-1 flex h-3.5 w-3.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-red-600 text-[8px] text-white font-bold items-center justify-center">{{ $totalBadge }}</span>
                            </span>
                        </x-nav-link>

                        <!-- Children Container -->
                        @if($hasChildren)
                        <div x-show="open && !collapsed"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="pl-3 sm:pl-4 mt-1 space-y-0.5 border-l-2 border-gray-100 dark:border-gray-800 ml-[13px] sm:ml-[15px]">
                            @foreach($menu->children as $child)
                            @php
                            $childLabelId = __($child->name);
                            $childLabelEn = $child->name_en ?: $childLabelId;

                            $childClick = menuClickScript($child->id, $child->route, $menuDisabled);
                            $childHref = $child->route ? route($child->route) : '#';
                            $childActive = $child->id === session('active_menu_id');

                            $childBadge =
                            ($child->id == 0 ? ($badgeCountsmenu['employeeBaru'] ?? 0) : 0) +
                            ($child->route === 'applicant' ? ($badgeCountsmenu['applicantBaru'] ?? 0) : 0) +
                            ($child->route === 'rekap_recruitment' ? ($badgeCountsmenu['rekap_recruitment'] ?? 0) : 0) +
                            ($child->route === 'recruitment_request' ? ($badgeCountsmenu['recruitment_request'] ?? 0) : 0) +
                            ($child->id == 43 ? ($badgeCountsmenu['cutiIzinPending'] ?? 0) : 0) +
                            ($child->id == 44 ? ($badgeCountsmenu['lemburPending'] ?? 0) : 0);
                            @endphp

                            <x-nav-link href="{{ $childHref }}"
                                @click.prevent="{{ $childClick }}"
                                :active="$childActive"
                                class="child-menu flex items-center justify-between px-2.5 sm:px-3 py-2 rounded-lg text-[11px] sm:text-[11.5px] font-medium transition-all duration-150
                        {{ $childActive
                            ? 'text-blue-600 dark:text-blue-400 font-semibold bg-blue-50/40 dark:bg-blue-950/20'
                            : 'text-gray-800 dark:text-white hover:bg-blue-200 dark:hover:bg-gray-600' }}
                        {{ $menuDisabled ? 'opacity-50 pointer-events-none' : '' }}">

                                <span class="flex items-center gap-2 min-w-0">
                                    @if($child->icon)
                                    <i class="fas {{ $child->icon }} w-3.5 text-center text-[11px] shrink-0
                                        {{ $childActive ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400' }}"></i>
                                    @endif
                                    <span class="menu-text truncate text-[11px] sm:text-xs"
                                        data-id="{{ $childLabelId }}"
                                        data-en="{{ $childLabelEn }}">{{ $childLabelId }}</span>
                                </span>

                                @if($childBadge > 0)
                                <span class="inline-flex items-center justify-center bg-red-600 text-white text-[9px] font-bold px-1.5 min-w-[16px] h-[16px] rounded-full">
                                    {{ $childBadge }}
                                </span>
                                @endif
                            </x-nav-link>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach

                    <div class="pt-2">
                        <x-nav-link href="{{ $appsUrl }}"
                            :active="false"
                            title="Kembali ke Apps"
                            data-id-title="Kembali ke Apps" data-en-title="Back to Apps"
                            :class="collapsed ? 'justify-center p-2.5 sm:p-3' : 'px-3 py-2.5'"
                            class="flex items-center gap-3 rounded-xl text-xs font-semibold tracking-wide transition-all duration-200 text-gray-800 dark:text-white hover:bg-blue-200 dark:hover:bg-gray-600">

                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h6v6H4zM14 6h6v6h-6zM4 16h6v4H4zM14 16h6v4h-6z" />
                            </svg>

                            <span x-show="!collapsed" class="truncate text-xs sm:text-sm"
                                data-id="Kembali ke Apps" data-en="Back to Apps">Kembali ke Apps</span>
                        </x-nav-link>
                    </div>
                </nav>
            </div>

        </aside>

        <!-- Ghost bar -->
        <div id="sidebar-ghost" class="sidebar-ghost hidden fixed top-0 left-0 h-screen w-1 bg-transparent hover:bg-blue-500/20 dark:hover:bg-blue-400/10 transition-colors z-30 cursor-pointer" role="button" aria-label="Buka sidebar" tabindex="0">
            <div id="sidebar-ghost-line" class="h-full w-px bg-gray-200/50 dark:bg-gray-800/40 backdrop-blur-sm"></div>
        </div>
        <!-- Content Area -->
        <!-- <div class="w-full  shadow-lg rounded-lg overflow-hidden"> -->
        <div class="flex flex-col min-h-screen flex-1 min-w-0 shadow-lg rounded-lg">
            <!-- Header -->
            <header
                class="sticky top-0 z-40
                bg-white dark:bg-slate-900/70
                backdrop-blur-2xl
                border-b border-slate-200/50 dark:border-slate-700/50
                shadow-sm">
                <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">


                    @php
                    $quotes = [
                    ['id' => 'Tetap positif, bekerja keras, wujudkan.', 'en' => 'Stay positive, work hard, make it happen.'],
                    ['id' => 'Setiap hari adalah awal yang baru.', 'en' => 'Every day is a new beginning.'],
                    ['id' => 'Dorong dirimu, karena tidak ada orang lain yang akan melakukannya untukmu.', 'en' => 'Push yourself, because no one else is going to do it for you.'],
                    ['id' => 'Kesuksesan bukan untuk yang malas.', 'en' => 'Success is not for the lazy.'],
                    ['id' => 'Terus maju, kamu hampir sampai.', 'en' => "Keep going, you're getting there."],
                    ['id' => 'Jangan berhenti sampai kamu bangga.', 'en' => "Don't stop until you're proud."],
                    ['id' => 'Jadilah lebih kuat dari alasanmu.', 'en' => 'Be stronger than your excuses.'],
                    ['id' => 'Percayalah pada dirimu dan semua yang ada padamu.', 'en' => 'Believe in yourself and all that you are.'],
                    ['id' => 'Satu-satunya batasmu adalah pikiranmu.', 'en' => 'Your only limit is your mind.'],
                    ['id' => 'Lakukan sesuatu hari ini yang akan disyukuri dirimu di masa depan.', 'en' => 'Do something today that your future self will thank you for.'],
                    ['id' => 'Kemajuan, bukan kesempurnaan.', 'en' => 'Progress, not perfection.'],
                    ['id' => 'Hal-hal besar tidak lahir dari zona nyaman.', 'en' => 'Great things never come from comfort zones.'],
                    ['id' => 'Bermimpi besar. Bekerja keras. Tetap fokus.', 'en' => 'Dream big. Work hard. Stay focused.'],
                    ['id' => 'Langkah kecil setiap hari.', 'en' => 'Small steps every day.'],
                    ['id' => 'Disiplin adalah tetap melakukannya meski sedang tidak ingin.', 'en' => "Discipline is doing it even when you don't feel like it."],
                    ['id' => 'Jadikan setiap hari mahakaryamu.', 'en' => 'Make each day your masterpiece.'],
                    ['id' => 'Kesuksesan tidak datang padamu, kamulah yang menjemputnya.', 'en' => "Success doesn't come to you. You go to it."],
                    ['id' => 'Kalau bukan sekarang, kapan lagi?', 'en' => 'If not now, when?'],
                    ['id' => 'Bekerjalah dalam diam, biarkan kesuksesan yang membuat kebisingan.', 'en' => 'Work in silence, let success make the noise.'],
                    ['id' => 'Bangun dengan tekad, tidur dengan kepuasan.', 'en' => 'Wake up with determination, go to bed with satisfaction.'],
                    ];

                    $dayOfYear = date('z'); // 0 - 365
                    srand($dayOfYear);
                    shuffle($quotes);
                    $quoteToday = $quotes[0];
                    srand();
                    @endphp
                    <!-- LEFT: Welcome + Quote -->
                    <div class="flex items-center gap-3 md:gap-4 min-w-0">
                        @php


                        // Foto user (sama seperti Matriks)
                        $photoBaseUrl = 'http://10.1.4.100/interbat';

                        $authEmp = Auth::user()->employee;
                        $employeePhoto = $authEmp?->photo_path;
                        $applicantPhoto = $authEmp?->applicant?->appPhoto;

                        if ($employeePhoto) {
                        $photoUrl = $photoBaseUrl . '/storage/' . $employeePhoto;
                        } elseif ($applicantPhoto) {
                        $photoUrl = $photoBaseUrl . '/' . $applicantPhoto;
                        } else {
                        $photoUrl = asset('images/default-avatar.png'); // default avatar dari project ini
                        }

                        // Background foto (hanya untuk foto karyawan yang transparan)
                        $photoBgStyle = '';
                        if ($employeePhoto) {
                        if (!empty($authEmp->photo_bg_path)) {
                        $photoBgStyle = "background-image:url('" . $photoBaseUrl . '/storage/' . $authEmp->photo_bg_path . "');background-size:cover;background-position:center;";
                        } elseif (!empty($authEmp->photo_bg_color) && preg_match('/^#[0-9a-fA-F]{6}$/', $authEmp->photo_bg_color)) {
                        $photoBgStyle = 'background-color:' . $authEmp->photo_bg_color . ';';
                        }
                        }
                        @endphp
                        <div class="relative group shrink-0">
                            <div class="absolute inset-0 rounded-xl md:rounded-2xl bg-gradient-to-br from-indigo-500/20 via-cyan-500/20 to-purple-500/20 blur-xl scale-110 opacity-0 group-hover:opacity-100 transition-all duration-500">
                            </div>

                            <img src="{{  $photoUrl
                                }}"
                                alt="Avatar"
                                style="object-position: top; {{ $photoBgStyle }}"
                                class="relative w-10 h-10 md:w-14 md:h-14 rounded-xl md:rounded-2xl object-cover ring-2 md:ring-4 bg-white ring-white dark:ring-slate-800 shadow-md md:shadow-xl">

                            <span class="absolute bottom-0 right-0 w-3 h-3 md:w-4 md:h-4 rounded-full bg-emerald-500 border-2 border-white dark:border-slate-900 animate-pulse">
                            </span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="font-bold text-sm md:text-base text-slate-900 dark:text-white truncate">
                                    <span data-id="Selamat datang," data-en="Welcome,">Welcome,</span>
                                    {{ Auth::user()->name }} 👋
                                </h2>

                                <span class="px-2 py-0.5 md:px-2.5 md:py-1 rounded-full text-[10px] md:text-xs font-medium bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400"
                                    data-id="Online" data-en="Online">
                                    Online
                                </span>
                            </div>

                            <p class="hidden sm:block text-xs md:text-sm text-slate-500 dark:text-slate-400 truncate max-w-xs md:max-w-xl"
                                data-id="{{ $quoteToday['id'] }}" data-en="{{ $quoteToday['en'] }}">
                                {{ $quoteToday['en'] }}
                            </p>
                        </div>
                    </div>
                    <!-- Right Side: User Profile & Dropdown -->
                    {{-- RIGHT --}}
                    <div class="flex items-center gap-4">

                        {{-- Language Toggle --}}
                        <button type="button" id="lang-toggle"
                            class="flex items-center gap-1 text-xs font-semibold px-2.5 py-1.5 rounded-md border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition"
                            aria-label="Toggle Language">
                            🌐 <span id="current-lang-text">ID</span>
                        </button>
                        @include('app1::shared.notif-bell')
                        {{-- Clock --}}
                        <div class="hidden md:flex flex-col text-right">
                            <span id="liveClock"
                                class="font-semibold text-slate-800 dark:text-white">
                            </span>

                            <span class="text-xs text-slate-500">
                                Asia/Jakarta
                            </span>
                        </div>

                        {{-- Profile Dropdown --}}
                        <div class="relative z-50" x-data="{ open: false }">

                            <button
                                @click="open = !open"
                                class="flex items-center gap-3
                    px-3 py-2 rounded-2xl
                    bg-white/50 dark:bg-slate-800/50
                    backdrop-blur-lg
                    border border-slate-200 dark:border-slate-700
                    hover:bg-white dark:hover:bg-slate-800
                    transition">



                                <svg
                                    class="w-4 h-4 text-slate-600 dark:text-slate-300"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>

                            </button>

                            {{-- Dropdown --}}
                            <div
                                x-show="open"
                                @click.away="open = false"
                                x-transition
                                class="absolute right-0 mt-3 w-72
                                bg-white/90 dark:bg-slate-800/90
                                backdrop-blur-xl
                                rounded-3xl
                                shadow-2xl
                                border border-slate-200 dark:border-slate-700
                                overflow-hidden">

                                <div class="p-4 md:p-5 border-b border-slate-200 dark:border-slate-700">

                                    <div class="flex items-center gap-3 min-w-0">

                                        <img
                                            src="{{ $photoUrl
                                                ? $photoUrl
                                                : env('APP_URL') . '/images/default-avatar.png'
                                            }}"
                                            alt="Avatar"
                                            style="object-position: top; {{ $photoBgStyle }}"
                                            class="w-10 h-10 md:w-12 md:h-12 bg-white rounded-xl object-cover shrink-0" />
                                        <div>
                                            <h4 class="font-semibold text-slate-900 dark:text-white">
                                                {{ Auth::user()->name }}
                                            </h4>

                                            <p class="text-xs text-slate-500 truncate">
                                                {{ Auth::user()->email }}
                                            </p>
                                        </div>

                                    </div>

                                </div>

                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center gap-3 px-4 py-3 md:px-5 md:py-3 text-sm md:text-base text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    ⚙️
                                    <span data-id="Pengaturan" data-en="Settings">Pengaturan</span>
                                </a>
                                <a href="{{ $appsUrl }}"
                                    class="flex items-center gap-3 px-4 py-3 md:px-5 md:py-3 text-sm md:text-base text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                    🏠
                                    <span data-id="Kembali ke Apps" data-en="Back to Apps">Kembali ke Apps</span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button type="submit"
                                        class="w-full text-left flex items-center gap-3 px-5 py-3
                            hover:bg-red-50 dark:hover:bg-red-900/20
                            text-red-600 transition">
                                        🚪
                                        <span data-id="Keluar" data-en="Logout">Logout</span>
                                    </button>
                                </form>

                            </div>

                        </div>
                    </div>

                </div>
            </header>


            <!-- Main Content -->
            <main class="flex-1  text-gray-800 dark:text-white">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer
                class="
                 border-slate-200/60 dark:border-slate-700/60

                bg-white
                dark:bg-slate-900/70

                backdrop-blur-xl
                ">

                <div class="px-6 py-5">

                    <div class="flex flex-col lg:flex-row items-center justify-between gap-4">

                        <!-- Left -->
                        <div class="flex flex-col sm:flex-row items-center gap-2 text-sm">

                            <span class="text-slate-500 dark:text-slate-400">
                                © {{ date('Y') }}
                            </span>

                            <span class="font-semibold text-slate-800 dark:text-white">
                                PT. Interbat
                            </span>

                            <span class="hidden sm:block text-slate-300">
                                •
                            </span>

                            <span class="text-slate-500 dark:text-slate-400"
                                data-id="Matriks Kompetensi" data-en="Competency Matriks">
                                Competency Matriks
                            </span>

                        </div>

                        <!-- Center -->
                        <div
                            class="
                flex items-center gap-2
                px-3 py-1.5

                rounded-full

                bg-emerald-50
                dark:bg-emerald-500/10

                border
                border-emerald-200
                dark:border-emerald-500/20">

                            <span
                                class="
                    w-2 h-2
                    rounded-full
                    bg-emerald-500
                    animate-pulse">
                            </span>

                            <span
                                class="
                    text-xs
                    font-medium
                    text-emerald-700
                    dark:text-emerald-400"
                                data-id="Sistem Aktif" data-en="System Online">

                                System Online

                            </span>

                        </div>

                        <!-- Right -->
                        <div class="flex items-center gap-3">

                            <div
                                class="
                    px-3 py-1.5
                    rounded-full

                    bg-slate-100
                    dark:bg-slate-800

                    border
                    border-slate-200
                    dark:border-slate-700">

                                <span
                                    class="
                        text-xs
                        font-mono
                        font-semibold
                        text-slate-700
                        dark:text-slate-300">

                                    v{{ config('app.version', '1.3.2') }}

                                </span>

                            </div>

                            <span
                                class="
                    text-xs
                    tracking-[0.2em]
                    uppercase
                    text-slate-400">

                                Build IT

                            </span>

                        </div>

                    </div>

                </div>

            </footer>
        </div>


    </div>



    <!-- Flowise embed (tetap) -->
    <!-- <script type="module">
        import Chatbot from "https://cdn.jsdelivr.net/npm/flowise-embed/dist/web.js"
        Chatbot.init({
            chatflowid: "926a4038-c109-45f5-88c0-975c67c9963e",
            apiHost: "http://10.10.10.26:3000",
            chatflowConfig: {
                // topK: 2
            },
            observersConfig: {
                observeUserInput: (userInput) => {
                    console.log({
                        userInput
                    });
                },
                observeMessages: (messages) => {
                    console.log({
                        messages
                    });
                },
                observeLoading: (loading) => {
                    console.log({
                        loading
                    });
                },
            },
            theme: {
                button: {
                    backgroundColor: '#3B81F6',
                    right: 20,
                    bottom: 20,
                    size: 48,
                    dragAndDrop: true,
                    iconColor: 'white',
                    customIconSrc: 'https://raw.githubusercontent.com/walkxcode/dashboard-icons/main/svg/google-messages.svg',
                    autoWindowOpen: {
                        autoOpen: false,
                        openDelay: 2,
                        autoOpenOnMobile: false,
                    },
                },
                disclaimer: {
                    title: 'Disclaimer',
                    message: 'By using this chatbot, you agree to the <a target="_blank" href="https://flowiseai.com/terms">Terms & Condition</a>',
                    textColor: 'black',
                    buttonColor: '#3b82f6',
                    buttonText: 'Start Chatting',
                    buttonTextColor: 'white',
                    blurredBackgroundColor: 'rgba(0, 0, 0, 0.4)',
                    backgroundColor: 'white',
                    denyButtonText: 'Cancel',
                    denyButtonBgColor: '#ef4444',
                },
                form: {
                    backgroundColor: 'white',
                    textColor: 'black',
                },
                chatWindow: {
                    showTitle: true,
                    showAgentMessages: true,
                    title: 'InterBot',
                    titleAvatarSrc: 'https://raw.githubusercontent.com/walkxcode/dashboard-icons/main/svg/google-messages.svg',
                    titleBackgroundColor: '#3B81F6',
                    titleTextColor: '#ffffff',
                    welcomeMessage: 'Hello! Ada yang bisa dibantu?',
                    errorMessage: 'Server belum aktif',
                    backgroundColor: '#ffffff',
                    backgroundImage: 'enter image path or link',
                    height: 700,
                    width: 400,
                    fontSize: 16,
                    starterPrompts: ['cara penggunaan aplikasi?', 'Kontak It?', 'Pengembang?'],
                    starterPromptFontSize: 15,
                    clearChatOnReload: false,
                    sourceDocsTitle: 'Sources:',
                    renderHTML: true,
                    botMessage: {
                        backgroundColor: '#f7f8ff',
                        textColor: '#303235',
                        showAvatar: true,
                        avatarSrc: 'https://cdn-icons-png.flaticon.com/512/4203/4203951.png',
                    },
                    userMessage: {
                        backgroundColor: '#3B81F6',
                        textColor: '#ffffff',
                        showAvatar: true,
                        avatarSrc: 'https://raw.githubusercontent.com/zahidkhawaja/langchain-chat-nextjs/main/public/usericon.png',
                    },
                    textInput: {
                        placeholder: 'Type your question',
                        backgroundColor: '#ffffff',
                        textColor: '#303235',
                        sendButtonColor: '#3B81F6',
                        maxChars: 50,
                        maxCharsWarningMessage: 'You exceeded the characters limit. Please input less than 50 characters.',
                        autoFocus: false,
                        sendMessageSound: true,
                        receiveMessageSound: true,
                    },
                    feedback: {
                        color: '#303235',
                    },
                    dateTimeToggle: {
                        date: true,
                        time: true,
                    },
                    footer: {
                        textColor: '#303235',
                        text: 'Powered by',
                        company: 'Interbat',
                        companyLink: 'https://www.interbat.co.id/',
                    },
                },
            },
        });
    </script> -->

    <!-- Chat Widget Component -->
    @auth
    @include('components.chat-widget')
    @endauth
    @auth
    <script>
        (function() {
            const token = @json(session('sso_token'));
            const PREFIX = '/interbat/messenger';
            if (!token) return;

            const isMessenger = (url) => String(url || '').includes(PREFIX);

            // fetch
            const origFetch = window.fetch;
            window.fetch = function(input, init = {}) {
                const url = typeof input === 'string' ? input : (input && input.url);
                if (isMessenger(url)) {
                    const headers = new Headers(init.headers || (input && input.headers) || {});
                    headers.set('Authorization', 'Bearer ' + token);
                    headers.set('Accept', 'application/json');
                    init = Object.assign({}, init, {
                        headers
                    });
                }
                return origFetch.call(this, input, init);
            };

            // XMLHttpRequest (juga dipakai axios / jQuery)
            const origOpen = XMLHttpRequest.prototype.open;
            const origSend = XMLHttpRequest.prototype.send;
            XMLHttpRequest.prototype.open = function(method, url) {
                this.__isMessenger = isMessenger(url);
                return origOpen.apply(this, arguments);
            };
            XMLHttpRequest.prototype.send = function() {
                if (this.__isMessenger) {
                    this.setRequestHeader('Authorization', 'Bearer ' + token);
                }
                return origSend.apply(this, arguments);
            };
        })();
    </script>

    <x-messenger-widget base="/interbat/messenger" right="5.5rem" right-sm="6rem" />
    @endauth
    <!-- ClockPicker JS -->
    <script src="{{ env('APP_URL') }}/assets/js/bootstrap-clockpicker.min.js"></script>

    <!-- jsPDF & AutoTable -->
    <script src="{{ env('APP_URL') }}/assets/js/jspdf.umd.min.js"></script>
    <script src="{{ env('APP_URL') }}/assets/js/jspdf.plugin.autotable.min.js"></script>

    <!-- XLSX, JSZip, FileSaver -->
    <script src="{{ env('APP_URL') }}/assets/js/xlsx.full.min.js"></script>
    <script src="{{ env('APP_URL') }}/assets/js/jszip.min.js"></script>
    <script src="{{ env('APP_URL') }}/assets/js/FileSaver.min.js"></script>

    <script src="{{ env('APP_URL') }}/assets/js/exceljs.min.js"></script>
    <!-- Flatpickr -->
    <script src="{{ env('APP_URL') }}/assets/js/flatpickr.min.js"></script>
    <script src="{{ env('APP_URL') }}/assets/js/monthSelect.min.js"></script>


    <!-- Summernote -->
    <script src="{{ env('APP_URL') }}/assets/js/summernote-lite.min.js"></script>

    <!-- DevExtreme -->
    <script src="{{ env('APP_URL') }}/assets/js/dx.all.js"></script>

    <!-- AOS -->
    <script src="{{ env('APP_URL') }}/assets/js/aos.js"></script>

    <script>
        $(document).ready(function() {
            // const sidebar = $("#main-sidebar");
            // const collapseBtn = $("#collapseSidebarBtn");
            // const collapseIcon = $("#collapseIcon");
            // const collapseText = $("#collapseText");
            // const ghost = $("#sidebar-ghost");

            // function collapseSidebar() {
            //     sidebar.toggleClass("w-72 w-12"); // width change
            //     sidebar.toggleClass("overflow-hidden");
            //     collapseIcon.toggleClass("rotate-180");
            //     collapseText.text(sidebar.hasClass("w-16") ? "Buka" : "Tutup");

            //     // Ghost bar muncul saat collapsed
            //     ghost.toggleClass("hidden", !sidebar.hasClass("w-16"));
            // }

            // // Desktop collapse button
            // collapseBtn.on("click", collapseSidebar);

            // // Ghost bar click (desktop)
            // ghost.on("click", collapseSidebar);





            // Toggle user dropdown
            $("#user-menu").click(function(e) {
                e.stopPropagation();
                $("#dropdown-menu").toggleClass("hidden");
            });

            // Hide dropdown when clicked outside
            $(document).click(function(e) {
                if (!$(e.target).closest('#user-menu').length) {
                    $("#dropdown-menu").addClass("hidden");
                }
            });

            // Menu search
            $('#menuSearch').on('keyup', function() {

                let keyword = $(this).val().toLowerCase().trim();
                if (keyword === '') {

                    $('.menu-wrapper').show();
                    $('.child-menu').show();

                    $('.menu-wrapper').each(function() {

                        const data = Alpine.$data(this);

                        if (data) {
                            data.open = false;
                        }

                    });

                    return;
                }
                $('.menu-wrapper').each(function() {

                    let wrapper = $(this);

                    let parent = wrapper.find('.parent-menu').first();
                    let parentText = parent.text().toLowerCase();

                    let parentMatch = parentText.includes(keyword);

                    let childMatch = false;

                    wrapper.find('.child-menu').hide();

                    wrapper.find('.child-menu').each(function() {

                        let child = $(this);
                        let childText = child.text().toLowerCase();

                        if (childText.includes(keyword)) {
                            child.show();
                            childMatch = true;
                        }
                    });

                    if (parentMatch) {

                        wrapper.show();
                        wrapper.find('.child-menu').show();

                    } else if (childMatch) {

                        wrapper.show();

                        wrapper.attr('x-data-open', 'true');

                        const data = Alpine.$data(wrapper[0]);

                        if (data) {
                            data.open = true;
                        }

                    } else {

                        wrapper.hide();
                    }
                });

            });

            // Initialize AOS
            AOS.init();
        });
    </script>
    <script>
        function updateClock() {
            const now = new Date();
            const locale = (window.appLang === 'en') ? 'en-US' : 'id-ID';

            document.getElementById('liveClock').innerHTML =
                now.toLocaleTimeString(locale, {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
        }

        updateClock();
        setInterval(updateClock, 1000);
    </script>

    <!-- Language toggle (localStorage: app_lang) -->
    <script>
        (function() {
            const DEFAULT_LANG = 'id';

            function getStoredLang() {
                try {
                    const l = localStorage.getItem('app_lang');
                    return (l === 'id' || l === 'en') ? l : DEFAULT_LANG;
                } catch (e) {
                    return DEFAULT_LANG;
                }
            }

            window.applyLanguage = function(lang) {
                if (lang !== 'id' && lang !== 'en') lang = DEFAULT_LANG;
                window.appLang = lang;

                try {
                    localStorage.setItem('app_lang', lang);
                } catch (e) {}

                document.documentElement.lang = lang;

                // Teks
                document.querySelectorAll('[data-id][data-en]').forEach(el => {
                    el.textContent = el.getAttribute('data-' + lang);
                });

                // Placeholder
                document.querySelectorAll('[data-id-placeholder]').forEach(el => {
                    el.placeholder = el.getAttribute('data-' + lang + '-placeholder');
                });

                // Atribut title (tooltip)
                document.querySelectorAll('[data-id-title]').forEach(el => {
                    el.title = el.getAttribute('data-' + lang + '-title');
                });

                const label = document.getElementById('current-lang-text');
                if (label) label.textContent = lang.toUpperCase();

                if (typeof updateClock === 'function') updateClock();
            };

            // Terapkan saat halaman dibuka
            window.applyLanguage(getStoredLang());

            // Tombol toggle
            const btn = document.getElementById('lang-toggle');
            if (btn) {
                btn.addEventListener('click', () => {
                    window.applyLanguage(window.appLang === 'id' ? 'en' : 'id');
                });
            }

            // Sinkron kalau bahasa diganti di tab lain
            window.addEventListener('storage', (e) => {
                if (e.key === 'app_lang') window.applyLanguage(getStoredLang());
            });
        })();
    </script>

</body>

</html>