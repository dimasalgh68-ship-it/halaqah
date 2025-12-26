<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Halaqah') }} - @yield('title', 'Dashboard')</title>

    <!-- Custom fonts for this template-->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700;800;900&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles -->
    <style>
        :root {
            --primary-color: #14b8a6;
            --primary-dark: #0f766e;
            --sidebar-width: 260px;
            --topbar-height: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f8f9fc;
            overflow-x: hidden;
        }

        #wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0f766e 0%, #14b8a6 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .sidebar.toggled {
            margin-left: calc(-1 * var(--sidebar-width));
        }

        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand-text {
            font-family: 'Amiri', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
        }

        .sidebar-brand-arabic {
            font-size: 2rem;
            letter-spacing: 2px;
        }

        .sidebar-brand-subtitle {
            font-family: 'Nunito', sans-serif;
            font-size: 0.7rem;
            letter-spacing: 1px;
            opacity: 0.9;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.15);
            margin: 1rem 0;
        }

        .sidebar-heading {
            padding: 0.5rem 1.5rem;
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.6);
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.5rem;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding-left: 2rem;
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left: 4px solid white;
        }

        .nav-link i {
            width: 1.5rem;
            margin-right: 0.75rem;
            font-size: 1rem;
        }

        /* Content Wrapper */
        #content-wrapper {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        #content-wrapper.toggled {
            margin-left: 0;
        }

        /* Topbar */
        .topbar {
            height: var(--topbar-height);
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: #5a5c69;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar-toggle:hover {
            background: #f8f9fc;
            color: var(--primary-color);
        }

        .topbar-nav {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-item-user {
            position: relative;
        }

        .user-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            background: #f8f9fc;
            border-radius: 50px;
            text-decoration: none;
            color: #5a5c69;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .user-dropdown-toggle:hover {
            background: #e9ecef;
            color: var(--primary-color);
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1rem;
        }

        /* Main Content */
        #content {
            flex: 1;
            padding: 2rem;
        }

        .page-heading {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: #858796;
            font-size: 0.95rem;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #e3e6f0;
            padding: 1.25rem 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            border-radius: 12px 12px 0 0 !important;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Stats Cards */
        .stats-card {
            border-left: 4px solid;
            padding: 1.5rem;
        }

        .stats-card.primary {
            border-left-color: var(--primary-color);
        }

        .stats-card.success {
            border-left-color: #1cc88a;
        }

        .stats-card.info {
            border-left-color: #36b9cc;
        }

        .stats-card.warning {
            border-left-color: #f6c23e;
        }

        .stats-label {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .stats-value {
            font-size: 2rem;
            font-weight: 800;
            color: #5a5c69;
        }

        .stats-icon {
            font-size: 2rem;
            color: #dddfeb;
        }

        /* Footer */
        .footer {
            background: white;
            padding: 1.5rem;
            text-align: center;
            color: #858796;
            font-size: 0.85rem;
            border-top: 1px solid #e3e6f0;
            margin-top: auto;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }

            .sidebar.toggled {
                margin-left: 0;
            }

            #content-wrapper {
                margin-left: 0;
            }

            .user-name {
                display: none;
            }

            #content {
                padding: 1rem;
            }

            .page-title {
                font-size: 1.5rem;
            }
        }

        /* Dropdown Menu */
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            padding: 0.5rem 0;
            margin-top: 0.5rem;
        }

        .dropdown-item {
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
            color: #5a5c69;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: #f8f9fc;
            color: var(--primary-color);
        }

        .dropdown-item i {
            width: 1.5rem;
            margin-right: 0.5rem;
        }

        .dropdown-divider {
            margin: 0.5rem 0;
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
        }
        /* Pagination styling */
        .pagination {
            margin-bottom: 0;
            gap: 5px;
        }
        .page-link {
            color: var(--primary-color);
            border-radius: 8px !important;
            border: 1px solid #e3e6f0;
            padding: 0.5rem 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .page-link:hover {
            background: #f8f9fc;
            color: var(--primary-dark);
            border-color: var(--primary-color);
        }
        .page-item.active .page-link {
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
            border-color: transparent;
            box-shadow: 0 4px 10px rgba(20, 184, 166, 0.3);
        }
        .page-item.disabled .page-link {
            background: #f8f9fc;
            color: #d1d3e2;
        }
    </style>

    @stack('styles')
</head>

@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

<body id="page-top" class="{{ $isMobile ? 'mobile-mode' : '' }}">
    <!-- Page Wrapper -->
    <div id="wrapper">
        @if(!$isMobile)
            <!-- Sidebar -->
        <ul class="sidebar" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand" href="{{ route('dashboard') }}">
                <div class="sidebar-brand-text">
                    <div class="sidebar-brand-arabic">حلقة</div>
                    <div class="sidebar-brand-subtitle">HALAQAH SYSTEM</div>
                </div>
            </a>

            <!-- Divider -->
            <div class="sidebar-divider"></div>

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Divider -->
            <div class="sidebar-divider"></div>

            @if(auth()->user()->hasRole('admin'))
                <!-- Heading -->
                <div class="sidebar-heading">Admin Menu</div>

                <!-- Nav Item - Students -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/students*') ? 'active' : '' }}" href="{{ route('admin.students.index') }}">
                        <i class="fas fa-fw fa-users"></i>
                        <span>Data Santri</span>
                    </a>
                </li>

                <!-- Nav Item - Ustadz -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/ustadz*') ? 'active' : '' }}" href="{{ route('admin.ustadz.index') }}">
                        <i class="fas fa-fw fa-user-tie"></i>
                        <span>Data Ustadz</span>
                    </a>
                </li>

                <!-- Nav Item - Halaqahs -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/halaqahs*') ? 'active' : '' }}" href="{{ route('admin.halaqahs.index') }}">
                        <i class="fas fa-fw fa-mosque"></i>
                        <span>Daftar Halaqah</span>
                    </a>
                </li>

                <!-- Nav Item - Reports Monitoring -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/halaqah-reports*') ? 'active' : '' }}" href="{{ route('admin.halaqah-reports.index') }}">
                        <i class="fas fa-fw fa-file-invoice"></i>
                        <span>Monitoring Rekapan</span>
                    </a>
                </li>

                <!-- Divider -->
                <div class="sidebar-divider"></div>
            @endif

            @if(auth()->user()->hasRole('ustadz'))
                <!-- Heading -->
                <div class="sidebar-heading">Ustadz Menu</div>

                <!-- Nav Item - Memorizations -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('ustadz/memorizations*') ? 'active' : '' }}" href="{{ route('ustadz.memorizations.index') }}">
                        <i class="fas fa-fw fa-book-quran"></i>
                        <span>Catatan Hafalan</span>
                    </a>
                </li>

                <!-- Nav Item - Attendances -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('ustadz/attendances') && !request()->is('ustadz/attendances-report') ? 'active' : '' }}" href="{{ route('ustadz.attendances.index') }}">
                        <i class="fas fa-fw fa-clipboard-check"></i>
                        <span>Presensi</span>
                    </a>
                </li>


                <!-- Nav Item - Attendance Report -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('ustadz/attendances-report') ? 'active' : '' }}" href="{{ route('ustadz.attendances.report') }}">
                        <i class="fas fa-fw fa-clipboard-list"></i>
                        <span>Laporan Absensi</span>
                    </a>
                </li>

                <!-- Nav Item - Memorization Report -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('ustadz/memorizations-report') ? 'active' : '' }}" href="{{ route('ustadz.memorizations.report') }}">
                        <i class="fas fa-fw fa-chart-line"></i>
                        <span>Rekapan Hafalan</span>
                    </a>
                </li>

                <!-- Nav Item - Monthly Submission -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('ustadz/halaqah-reports*') ? 'active' : '' }}" href="{{ route('ustadz.halaqah-reports.index') }}">
                        <i class="fas fa-fw fa-file-export"></i>
                        <span>Setoran Rekapan</span>
                    </a>
                </li>

                <!-- Divider -->
                <div class="sidebar-divider"></div>
            @endif

            <!-- Heading -->
            <div class="sidebar-heading">Akun</div>

            <!-- Nav Item - Profile -->
            <li class="nav-item">
                <a class="nav-link {{ request()->is('profile*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <i class="fas fa-fw fa-user"></i>
                    <span>Profil</span>
                </a>
            </li>

            <!-- Divider -->
            <div class="sidebar-divider d-none d-md-block"></div>
        </ul>
        <!-- End of Sidebar -->
        @endif

        <!-- Content Wrapper -->
        <div id="content-wrapper">
            @if(!$isMobile)
                <!-- Topbar -->
                <nav class="topbar">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggle" class="sidebar-toggle">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="topbar-nav">
                        <!-- Nav Item - User Information -->
                        <li class="nav-item-user dropdown">
                            <a class="user-dropdown-toggle dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="user-name d-none d-lg-inline">{{ auth()->user()->name }}</span>
                                <div class="user-avatar">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            </a>
                            <!-- Dropdown - User Information -->
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user fa-sm"></i>
                                        Profil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt fa-sm"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->
            @endif

            <!-- Main Content -->
            <div id="content" class="{{ $isMobile ? 'p-0 pt-8 pb-[120px]' : '' }}">
                @yield('content')
            </div>
            <!-- End of Main Content -->

            @if(!$isMobile)
                <!-- Footer -->
                <footer class="footer">
                    <div>
                        Copyright &copy; Halaqah System {{ date('Y') }}
                    </div>
                </footer>
                <!-- End of Footer -->
            @endif
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    @if($isMobile)
        <!-- Bottom Navigation for Mobile -->
        <nav class="fixed bottom-0 left-0 right-0 border-t border-white/10 px-1 py-3 flex justify-around items-end z-50 rounded-t-[32px]" style="background: rgba(6, 78, 59, 0.9); backdrop-filter: blur(20px); color: white; position: fixed; box-shadow: 0 -10px 40px rgba(0,0,0,0.4); height: 85px;">
            <a href="{{ auth()->user()->hasRole('ustadz') ? route('mobile.ustadz.dashboard') : route('dashboard') }}" class="flex flex-col items-center pb-2 {{ (request()->routeIs('mobile.ustadz.dashboard') || request()->routeIs('dashboard')) ? 'text-emerald-400' : 'text-white/50' }}" style="text-decoration: none; width: 20%;">
                <i class="fas fa-house text-xl mb-1"></i>
                <span style="font-size: 9px; font-weight: 600;">Beranda</span>
            </a>
            <a href="{{ route('ustadz.attendances.today') }}" class="flex flex-col items-center pb-2 {{ request()->routeIs('ustadz.attendances.today') ? 'text-emerald-400' : 'text-white/50' }}" style="text-decoration: none; width: 20%;">
                <i class="fas fa-clipboard-check text-xl mb-1"></i>
                <span style="font-size: 9px; font-weight: 600;">Absensi</span>
            </a>
            
            <div class="relative flex flex-col items-center" style="width: 20%; height: 100%;">
                <a href="{{ route('ustadz.memorizations.create') }}" class="absolute -top-10 w-14 h-14 rounded-full flex items-center justify-center border-4 border-[#064e3b] shadow-[0_8px_20px_rgba(16,185,129,0.4)] text-white transition-transform active:scale-90" style="text-decoration: none; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <i class="fas fa-plus text-xl"></i>
                </a>
            </div>

            <a href="{{ route('ustadz.memorizations.index') }}" class="flex flex-col items-center pb-2 {{ request()->routeIs('ustadz.memorizations.index') ? 'text-emerald-400' : 'text-white/50' }}" style="text-decoration: none; width: 20%;">
                <i class="fas fa-book-quran text-xl mb-1"></i>
                <span style="font-size: 9px; font-weight: 600;">Hafalan</span>
            </a>
            <a href="{{ route('ustadz.memorizations.report') }}" class="flex flex-col items-center pb-2 {{ request()->routeIs('ustadz.memorizations.report') ? 'text-emerald-400' : 'text-white/50' }}" style="text-decoration: none; width: 20%;">
                <i class="fas fa-chart-line text-xl mb-1"></i>
                <span style="font-size: 9px; font-weight: 600;">Rekapan</span>
            </a>
        </nav>
        
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            .mobile-mode { background-color: #064e3b !important; color: white !important; overflow-x: hidden; min-height: 100vh; }
            .mobile-mode #content-wrapper { background-color: transparent !important; margin: 0 !important; min-height: 100vh; display: block; }
            .mobile-mode .page-title { color: #ffffff !important; border-left-color: #10b981 !important; }
            .mobile-mode .page-subtitle { color: rgba(255,255,255,0.7) !important; }
            .glass { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
            a { transition: all 0.2s ease; }
        </style>
    @endif

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom scripts -->
    <script>
        // Toggle Sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('accordionSidebar');
            const contentWrapper = document.getElementById('content-wrapper');
            
            sidebar.classList.toggle('toggled');
            contentWrapper.classList.toggle('toggled');
        });

        // Animate cards on load
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('animate-slide-in');
                }, index * 100);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
