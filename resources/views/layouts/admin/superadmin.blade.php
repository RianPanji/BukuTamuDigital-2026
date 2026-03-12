<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $appSetting->app_name ?? config('app.name', 'Buku Tamu Digital') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        function updateClock() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateStr = now.toLocaleDateString('en-US', options);
            const timeStr = now.toLocaleTimeString('en-US', { hour12: true });

            document.getElementById('current-date').textContent = dateStr;
            document.getElementById('current-time').textContent = timeStr;
        }

        setInterval(updateClock, 1000);
        window.addEventListener('DOMContentLoaded', updateClock);

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('sidebar-collapsed');

            const isCollapsed = sidebar.classList.contains('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        }

        window.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                sidebar.classList.add('sidebar-collapsed');
            }
        });

        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('userDropdown');
            const button = document.getElementById('userDropdownButton');
            if (!button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

    <style>
        #sidebar { transition: width 0.3s ease; }
        #sidebar.sidebar-collapsed { width: 5rem; }
        #sidebar.sidebar-collapsed .sidebar-text { display: none; }
        #sidebar.sidebar-collapsed .logo-text { display: none; }
        #sidebar.sidebar-collapsed .logo-container { justify-content: center; }
        #sidebar.sidebar-collapsed ~ #mainContent { margin-left: 5rem; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">
<div class="min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="w-72 bg-gradient-to-b from-blue-500 to-blue-600 text-white hidden md:flex md:flex-col fixed left-0 top-0 h-screen z-40">
        <div class="px-6 py-6 logo-container">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-lg bg-white flex items-center justify-center overflow-hidden shadow-lg flex-shrink-0">
                    @if($appSetting->logo_path)
                        <img src="{{ asset('storage/' . $appSetting->logo_path) }}"
                             class="w-full h-full object-cover" alt="logo">
                    @else
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    @endif
                </div>

                <div class="flex-1 logo-text">
                    <div class="text-base font-bold leading-tight">
                        {{ $appSetting->app_name ?? 'Diskominfo' }}
                    </div>
                    <div class="text-xs text-blue-100 mt-0.5">
                        {{ $appSetting->institution_name ?? 'Guest Book System' }}
                    </div>
                </div>
            </div>
        </div>

        <nav class="px-4 py-2 flex-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 shadow-sm' : 'hover:bg-white/10' }}"
               title="Dashboard">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="font-medium text-sm sidebar-text">Dashboard</span>
            </a>

            <a href="{{ route('admin.submissions.index') }}"
               class="mt-1 flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.submissions.*') ? 'bg-white/20 shadow-sm' : 'hover:bg-white/10' }}"
               title="Pengajuan Masuk">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <span class="font-medium text-sm sidebar-text">Pengajuan Masuk</span>
            </a>

            <a href="{{ route('admin.ongoing.index') }}"
               class="mt-1 flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.ongoing.*') ? 'bg-white/20 shadow-sm' : 'hover:bg-white/10' }}"
               title="Kunjungan Berlangsung">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium text-sm sidebar-text">Kunjungan Berlangsung</span>
            </a>

            <a href="{{ route('admin.visits.index') }}"
               class="mt-1 flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.visits.*') ? 'bg-white/20 shadow-sm' : 'hover:bg-white/10' }}"
               title="Data Kunjungan">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span class="font-medium text-sm sidebar-text">Data Kunjungan</span>
            </a>

            <a href="{{ route('admin.statistics.index') }}"
               class="mt-1 flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.statistics.*') ? 'bg-white/20 shadow-sm' : 'hover:bg-white/10' }}"
               title="Statistik">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span class="font-medium text-sm sidebar-text">Statistik</span>
            </a>

            <a href="{{ route('admin.reports.index') }}"
               class="mt-1 flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.reports.*') ? 'bg-white/20 shadow-sm' : 'hover:bg-white/10' }}"
               title="Laporan">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="font-medium text-sm sidebar-text">Laporan</span>
            </a>

            {{-- ✅ FIX: Bidang/Unit --}}
            <a href="{{ route('admin.bidang.index') }}"
               class="mt-1 flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.bidang.*') ? 'bg-white/20 shadow-sm' : 'hover:bg-white/10' }}"
               title="Bidang/Unit">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <span class="font-medium text-sm sidebar-text">Bidang/Unit</span>
            </a>

            <a href="{{ route('admin.employees.index') }}"
               class="mt-1 flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.employees.*') ? 'bg-white/20 shadow-sm' : 'hover:bg-white/10' }}"
               title="Pegawai">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span class="font-medium text-sm sidebar-text">Pegawai</span>
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="mt-1 flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.users.*') ? 'bg-white/20 shadow-sm' : 'hover:bg-white/10' }}"
               title="User (Petugas)">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                </svg>
                <span class="font-medium text-sm sidebar-text">User (Petugas)</span>
            </a>

            <a href="{{ route('admin.activity-logs.index') }}"
               class="mt-1 flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.activity-logs.*') ? 'bg-white/20 shadow-sm' : 'hover:bg-white/10' }}"
               title="Log Aktivitas">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                <span class="font-medium text-sm sidebar-text">Log Aktivitas</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit"
                        class="w-full text-left flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all hover:bg-white/10"
                        title="Logout">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="font-medium text-sm sidebar-text">Logout</span>
                </button>
            </form>
        </nav>
    </aside>

    {{-- MAIN --}}
    <main id="mainContent" class="flex-1 ml-72 transition-all duration-300">
        {{-- HEADER --}}
        <header class="bg-white border-b shadow-sm">
            <div class="px-6 py-4 flex items-center justify-between">

                <button onclick="toggleSidebar()" class="p-2 hover:bg-slate-100 rounded-lg transition-colors">
                    <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <div class="flex items-center gap-4">
                    <div class="text-sm text-slate-600 hidden lg:block">
                        <div class="font-semibold" id="current-date">Thursday, January 15, 2026</div>
                        <div class="text-xs text-slate-500" id="current-time">07:36:55 AM</div>
                    </div>

                    <div class="relative">
                        @include('layouts.admin._notifications')
                    </div>

                    <div class="relative pl-4 border-l">
                        <button id="userDropdownButton" onclick="toggleDropdown()" class="flex items-center gap-3 hover:bg-slate-50 rounded-lg p-1 transition-colors">
                            <div class="text-right hidden sm:block">
                                <div class="text-sm font-semibold">{{ auth()->user()->name ?? 'Super Admin' }}</div>
                                <div class="text-xs text-slate-500">Administrator</div>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-sm">
                                SA
                            </div>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div id="userDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-slate-200 py-2 z-50">
                            <div class="px-4 py-3 border-b border-slate-100">
                                <div class="text-sm font-semibold text-slate-900">{{ auth()->user()->name ?? 'Super Admin' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ auth()->user()->email ?? 'admin@example.com' }}</div>
                            </div>

                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span class="text-sm text-slate-700">Profile</span>
                            </a>

                            {{-- Settings hanya ada untuk super_admin; aman pakai @can/@if role --}}
                            @if(auth()->user()?->role === 'super_admin')
                                <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 transition-colors">
                                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span class="text-sm text-slate-700">Settings</span>
                                </a>
                            @endif

                            <div class="border-t border-slate-100 my-2"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 hover:bg-red-50 transition-colors text-left">
                                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    <span class="text-sm text-red-600 font-medium">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        <div class="p-6">
            @yield('content')
        </div>
    </main>

</div>
</body>
</html>
