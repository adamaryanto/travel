<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — ValteraTravel</title>
    <link rel="icon" href="{{ asset('favicon.png') }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            DEFAULT: '#0f6b6e',
                            light: '#0b5457',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts: Inter & Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>

    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">

    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .sidebar-transition { transition: width 0.3s ease-in-out; }
        .text-transition { transition: all 0.3s ease-in-out; }

        @media (max-width: 767px) {
            #sidebar {
                display: flex !important;
                position: fixed !important;
                top: 0 !important;
                bottom: 0 !important;
                left: 0 !important;
                z-index: 50 !important;
                transition: transform 0.3s ease-in-out !important;
                transform: translateX(-100%);
            }
            #sidebar.translate-x-0 {
                transform: translateX(0) !important;
            }

            html, body {
                height: auto !important;
                min-height: 100%;
            }

            body.vt-admin-body {
                display: block !important;
                min-height: 100dvh;
                overflow: visible !important;
            }

            .vt-admin-shell {
                overflow: visible !important;
            }

            main.vt-admin-main {
                height: auto !important;
                overflow: visible !important;
                padding-bottom: calc(2rem + env(safe-area-inset-bottom)) !important;
            }
        }
        @media (max-width: 639px) {
            .notification-dropdown {
                right: -4rem !important;
                width: 18rem !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f7f8f8] text-[#10272b] h-screen flex overflow-hidden vt-admin-body">

    <!-- BACKDROP FOR MOBILE -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-[#10272b]/30 z-40 hidden transition-all duration-300 opacity-0"></div>

    <!-- SIDEBAR -->
    <aside id="sidebar" class="w-64 bg-white border-r border-[#e5ebe8] hidden md:flex flex-col flex-shrink-0 z-20 sidebar-transition overflow-x-hidden shadow-none">
        <!-- Logo Area -->
        <div class="h-16 flex items-center px-6 border-b border-[#eef2f0] shrink-0 overflow-hidden">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center" style="text-decoration: none;">
                <div id="sidebarLogo" class="text-transition max-w-[200px] opacity-100 whitespace-nowrap">
                    <h1 class="text-lg font-semibold tracking-tight text-[#10272b] leading-none">Valtera<span class="text-[#0f6b6e]">Travel</span></h1>
                </div>
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
               class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'admin-nav-link-active' : '' }}">
                <i data-lucide="layout-dashboard" size="20" class="admin-nav-icon"></i>
                <span class="sidebar-text text-transition max-w-[200px] opacity-100 ml-3">Dashboard</span>
            </a>

            <a href="{{ route('admin.packages.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.packages.*') ? 'admin-nav-link-active' : '' }}">
                <i data-lucide="briefcase" size="20" class="admin-nav-icon"></i>
                <span class="sidebar-text text-transition max-w-[200px] opacity-100 ml-3">Paket Wisata</span>
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'admin-nav-link-active' : '' }}">
                <i data-lucide="tags" size="20" class="admin-nav-icon"></i>
                <span class="sidebar-text text-transition max-w-[200px] opacity-100 ml-3">Kategori Paket</span>
            </a>

            <a href="{{ route('admin.inquiries.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.inquiries.*') ? 'admin-nav-link-active' : '' }}">
                <i data-lucide="mail" size="20" class="admin-nav-icon"></i>
                <span class="sidebar-text text-transition max-w-[200px] opacity-100 ml-3 flex-grow">Semua Inquiry</span>
                @if (($adminNewInquiryCount ?? 0) > 0)
                    <span class="ml-auto min-w-[20px] h-5 px-1.5 text-[10px] font-semibold bg-red-500 text-white rounded-full flex items-center justify-center">{{ $adminNewInquiryCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'admin-nav-link-active' : '' }}">
                <i data-lucide="user-round" size="20" class="admin-nav-icon"></i>
                <span class="sidebar-text text-transition max-w-[200px] opacity-100 ml-3">User</span>
            </a>

            <div class="pt-4 pb-2 px-3">
                <span class="sidebar-text text-xs font-medium text-[#8a9997] opacity-100 text-transition">Konfigurasi</span>
            </div>

            <a href="{{ route('admin.landing-content.edit') }}"
               class="admin-nav-link {{ request()->routeIs('admin.landing-content.*') ? 'admin-nav-link-active' : '' }}">
                <i data-lucide="file-text" size="20" class="admin-nav-icon"></i>
                <span class="sidebar-text text-transition max-w-[200px] opacity-100 ml-3">Konten Landing</span>
            </a>

            <a href="{{ route('admin.accounts.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.accounts.*') ? 'admin-nav-link-active' : '' }}">
                <i data-lucide="users" size="20" class="admin-nav-icon"></i>
                <span class="sidebar-text text-transition max-w-[200px] opacity-100 ml-3">Akun Admin</span>
            </a>

            <div class="pt-4 pb-2 px-3">
                <span class="sidebar-text text-xs font-medium text-[#8a9997] opacity-100 text-transition">Lainnya</span>
            </div>

            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="admin-nav-link">
                <i data-lucide="external-link" size="20" class="admin-nav-icon"></i>
                <span class="sidebar-text text-transition max-w-[200px] opacity-100 ml-3">Lihat Situs</span>
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT WRAPPER -->
    <div class="flex-1 flex flex-col overflow-hidden vt-admin-shell">
        <!-- HEADER -->
        <header class="h-16 bg-white border-b border-[#e5ebe8] flex items-center justify-between px-6 z-10 shrink-0 shadow-none">
            <div class="flex items-center gap-4">
                <button id="sidebarToggle" type="button" class="text-[#6b7c7a] hover:text-[#0f6b6e] focus:outline-none transition-colors p-1.5 hover:bg-[#f3f7f5] rounded-lg">
                    <i data-lucide="menu" size="20"></i>
                </button>
            </div>

            <div class="flex items-center gap-4">
                <!-- NOTIFICATION BELL & DROPDOWN -->
                <div class="group relative">
                    <a href="{{ route('admin.inquiries.index') }}" class="relative p-2 text-[#6b7c7a] hover:text-[#0f6b6e] hover:bg-[#f3f7f5] rounded-lg transition-colors inline-flex items-center justify-center">
                        <i data-lucide="bell" size="20"></i>
                        @if (($adminNewInquiryCount ?? 0) > 0)
                            <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                        @endif
                    </a>

                    <div class="absolute right-0 top-full mt-1 w-80 bg-white border border-[#e5ebe8] rounded-xl shadow-xl opacity-0 invisible pointer-events-none group-hover:opacity-100 group-hover:visible group-hover:pointer-events-auto transition-all duration-200 z-[100] transform origin-top-right scale-95 group-hover:scale-100 p-2 notification-dropdown">
                        <div class="px-4 py-3 border-b border-[#eef2f0] flex justify-between items-center">
                            <h4 class="text-sm font-semibold text-[#10272b]">Pemberitahuan</h4>
                            <span class="text-[10px] font-medium text-[#0f6b6e] bg-[#eaf3f2] px-2 py-0.5 rounded-md">{{ $adminNewInquiryCount ?? 0 }} Baru</span>
                        </div>
                        <div class="p-1.5 space-y-1">
                            <a href="{{ route('admin.inquiries.index') }}" class="flex items-start gap-3 p-3 rounded-xl hover:bg-[#f3f7f5] transition-all">
                                <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                                    <i data-lucide="mail" size="18"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-[#10272b] leading-tight">Inquiry Masuk</p>
                                    <p class="text-xs text-[#6b7c7a] mt-0.5">Ada {{ $adminNewInquiryCount ?? 0 }} inquiry baru yang perlu ditindaklanjuti.</p>
                                    <span class="text-xs font-medium text-[#0f6b6e] mt-2 block">Periksa Inquiry &rarr;</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="h-8 w-px bg-[#f3f7f5] mx-1"></div>

                <!-- PROFILE DROPDOWN -->
                <div class="flex items-center gap-4 relative">
                    <div id="adminProfileDropdownTrigger" class="flex items-center gap-3 pl-4 border-l border-[#eef2f0] cursor-pointer group">
                        <span class="w-9 h-9 rounded-lg bg-[#10272b] text-white flex items-center justify-center text-sm font-semibold group-hover:ring-2 group-hover:ring-[#0f6b6e]/20 transition-all">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <div class="hidden md:block text-left">
                            <p class="text-sm font-medium text-[#10272b] leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-[#8a9997] mt-0.5 capitalize">{{ auth()->user()->role ?? 'admin' }}</p>
                        </div>
                        <i data-lucide="chevron-down" size="14" class="text-[#8a9997] hidden md:block ml-1"></i>
                    </div>

                    <div id="adminProfileDropdownMenu" class="absolute right-0 top-full mt-2 w-56 bg-white border border-[#e5ebe8] rounded-xl shadow-xl opacity-0 invisible pointer-events-none transition-all duration-200 z-50 transform origin-top-right scale-95 p-2">
                        <div class="px-4 py-3 border-b border-[#eef2f0] mb-1">
                            <p class="text-sm font-medium text-[#10272b]">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-[#8a9997] truncate">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 px-3 py-2 text-sm text-[#6b7c7a] hover:text-[#0f6b6e] hover:bg-[#f3f7f5] rounded-lg transition-colors">
                            <i data-lucide="user-round" size="16"></i> Edit Profil
                        </a>
                        <div class="border-t border-[#eef2f0] my-1"></div>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                <i data-lucide="log-out" size="16"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#f7f8f8] p-6 md:p-8 vt-admin-main">
            @if (! request()->routeIs('admin.dashboard'))
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight font-outfit uppercase">@yield('title', 'Admin')</h2>
                        @hasSection('subtitle')
                            <p class="text-sm text-slate-500 mt-1">@yield('subtitle')</p>
                        @endif
                    </div>
                    @hasSection('header_actions')
                        <div class="flex gap-2">@yield('header_actions')</div>
                    @endif
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();

        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarTexts = document.querySelectorAll('.sidebar-text');
        const sidebarLogo = document.getElementById('sidebarLogo');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');
        let isSidebarOpen = true;
        let isMobileSidebarOpen = false;

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                const isMobile = window.innerWidth < 768;
                if (isMobile) {
                    isMobileSidebarOpen = !isMobileSidebarOpen;
                    if (isMobileSidebarOpen) {
                        sidebar.classList.add('translate-x-0');
                        sidebarBackdrop.classList.remove('hidden');
                        setTimeout(() => sidebarBackdrop.classList.add('opacity-100'), 10);
                    } else {
                        sidebar.classList.remove('translate-x-0');
                        sidebarBackdrop.classList.remove('opacity-100');
                        setTimeout(() => sidebarBackdrop.classList.add('hidden'), 300);
                    }
                } else {
                    isSidebarOpen = !isSidebarOpen;
                    if (isSidebarOpen) {
                        sidebar.classList.remove('w-20');
                        sidebar.classList.add('w-64');
                        sidebarLogo.classList.remove('max-w-0', 'opacity-0');
                        sidebarLogo.classList.add('max-w-[200px]', 'opacity-100');
                        sidebarTexts.forEach(el => {
                            el.classList.remove('max-w-0', 'opacity-0', 'ml-0');
                            el.classList.add('max-w-[200px]', 'opacity-100', 'ml-3');
                        });
                    } else {
                        sidebar.classList.remove('w-64');
                        sidebar.classList.add('w-20');
                        sidebarLogo.classList.remove('max-w-[200px]', 'opacity-100');
                        sidebarLogo.classList.add('max-w-0', 'opacity-0');
                        sidebarTexts.forEach(el => {
                            el.classList.remove('max-w-[200px]', 'opacity-100', 'ml-3');
                            el.classList.add('max-w-0', 'opacity-0', 'ml-0');
                        });
                    }
                }
            });
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', () => {
                isMobileSidebarOpen = false;
                sidebar.classList.remove('translate-x-0');
                sidebarBackdrop.classList.remove('opacity-100');
                setTimeout(() => sidebarBackdrop.classList.add('hidden'), 300);
            });
        }

        const profileTrigger = document.getElementById('adminProfileDropdownTrigger');
        const profileMenu = document.getElementById('adminProfileDropdownMenu');

        if (profileTrigger && profileMenu) {
            profileTrigger.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = profileMenu.classList.contains('invisible');
                if (isHidden) {
                    profileMenu.classList.remove('opacity-0', 'invisible', 'pointer-events-none', 'scale-95');
                    profileMenu.classList.add('opacity-100', 'visible', 'pointer-events-auto', 'scale-100');
                } else {
                    profileMenu.classList.remove('opacity-100', 'visible', 'pointer-events-auto', 'scale-100');
                    profileMenu.classList.add('opacity-0', 'invisible', 'pointer-events-none', 'scale-95');
                }
            });

            document.addEventListener('click', (e) => {
                if (!profileTrigger.contains(e.target) && !profileMenu.contains(e.target)) {
                    profileMenu.classList.remove('opacity-100', 'visible', 'pointer-events-auto', 'scale-100');
                    profileMenu.classList.add('opacity-0', 'invisible', 'pointer-events-none', 'scale-95');
                }
            });
        }
    </script>

    <script>
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (typeof Swal === 'undefined') {
                    return;
                }

                event.preventDefault();
                Swal.fire({
                    title: 'Yakin?',
                    text: form.dataset.confirm,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#0f6b6e',
                    cancelButtonColor: '#6b7c7a',
                    confirmButtonText: 'Ya, lanjutkan',
                    cancelButtonText: 'Batal'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        document.querySelectorAll('[data-block-trigger]').forEach(function (button) {
            button.addEventListener('click', function () {
                var form = button.closest('form');
                var reasonInput = form.querySelector('.vt-block-reason');

                if (typeof Swal === 'undefined') {
                    if (button.dataset.active === '1') {
                        var reason = prompt('Alasan blokir:');
                        if (! reason) return;
                        reasonInput.value = reason;
                    }
                    form.submit();
                    return;
                }

                if (button.dataset.active !== '1') {
                    Swal.fire({
                        title: 'Buka blokir ' + button.dataset.name + '?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0f6b6e',
                        cancelButtonColor: '#6b7c7a',
                        confirmButtonText: 'Ya, buka blokir',
                        cancelButtonText: 'Batal'
                    }).then(function (result) {
                        if (result.isConfirmed) form.submit();
                    });
                    return;
                }

                Swal.fire({
                    title: 'Blokir ' + button.dataset.name + '?',
                    input: 'textarea',
                    inputPlaceholder: 'Tulis alasan blokir...',
                    inputAttributes: { maxlength: 500 },
                    showCancelButton: true,
                    confirmButtonColor: '#0f6b6e',
                    cancelButtonColor: '#6b7c7a',
                    confirmButtonText: 'Blokir',
                    cancelButtonText: 'Batal',
                    inputValidator: function (value) {
                        if (! value || ! value.trim()) return 'Alasan blokir wajib diisi.';
                    }
                }).then(function (result) {
                    if (result.isConfirmed) {
                        reasonInput.value = result.value.trim();
                        form.submit();
                    }
                });
            });
        });
    </script>

    @if (session('success') || session('error') || $errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Swal === 'undefined') {
                    return;
                }

                @if (session('success'))
                    Swal.fire({
                        title: 'Berhasil!',
                        text: @json(session('success')),
                        icon: 'success',
                        confirmButtonColor: '#0f6b6e'
                    });
                @endif

                @if (session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: @json(session('error'))
                    });
                @endif

                @if ($errors->any())
                    Swal.fire({
                        icon: 'error',
                        title: 'Periksa kembali isian Anda',
                        text: @json($errors->first())
                    });
                @endif
            });
        </script>
    @endif
    @stack('scripts')
</body>
</html>
