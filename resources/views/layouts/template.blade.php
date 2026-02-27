<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Al Amin Insurance — @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')

</head>

<body>

    <div id="overlay"></div>

    <!-- [3] Toast Stack -->
    <div class="aim-toast-stack" id="aim-toast-stack"></div>

    <!-- ══════════════════════════════════════
        SIDEBAR
    ══════════════════════════════════════ -->
    <aside id="sidebar">

        <div class="sb-logo">
            <div class="logo-row">
                <div class="logo-ic"><i class="fa-solid fa-shield-heart"></i></div>
                <div class="logo-tx">
                    <strong>PT. Al Amin Insurance</strong>
                    <span>Asuransi Jiwa Syariah</span>
                </div>
            </div>
            <button id="sbClose" aria-label="Tutup sidebar"><i class="fa-solid fa-xmark"></i></button>
        </div>

        @foreach ($sidebarMenus as $group => $menus)
            <div class="nav-group">
                <span class="nav-lbl">{{ $group }}</span>

                @foreach ($menus->whereNull('parent_id') as $menu)
                    @include('layouts.partials.sidebar-item', ['menu' => $menu, 'allMenus' => $menus])
                @endforeach

            </div>
        @endforeach


        <div class="sb-footer">
            <div class="status-row">
                <div class="s-dot"></div>
                <span>Sistem <strong style="color:var(--green)">Online</strong> · 09 Jan 2024</span>
            </div>
            <div class="user-panel">
                <div class="u-ava">IT</div>
                <div class="u-info">
                    <div class="u-name">IT Administrator</div>
                    <div class="u-role">it@alamin.co.id</div>
                </div>
                <i class="fa-solid fa-chevron-right u-chv"></i>
            </div>
        </div>

    </aside>

    <!-- ══════════════════════════════════════
     LAYOUT
    ══════════════════════════════════════ -->
    <div id="layout">

        <!-- TOPBAR -->
        <header class="topbar">
            <button id="hambBtn" aria-label="Toggle sidebar" aria-expanded="true">
                <i class="fa-solid fa-bars"></i>
            </button>

            <nav class="breadcrumb">
                <span>PT. Al Amin</span>
                <i class="fa-solid fa-chevron-right sep"></i>
                <span class="cur">Dashboard</span>
            </nav>

            <div class="srch">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Cari nasabah, polis, klaim...">
            </div>

            <div class="tb-actions">
                <button class="tb-btn" title="Refresh"><i class="fa-solid fa-rotate-right"></i></button>
                <button class="tb-btn" title="Notifikasi">
                    <i class="fa-solid fa-bell"></i>
                    <div class="notif-dot"></div>
                </button>
                <button class="tb-btn" title="Error Log"><i class="fa-solid fa-triangle-exclamation"></i></button>
                <div class="user-chip">
                    <div class="c-ava">IT</div>
                    <div>
                        <div class="c-name">IT Admin</div>
                        <div class="c-role">Administrator</div>
                    </div>
                </div>
            </div>
        </header>


        <!-- CONTENT -->
        <main>
            @yield('content')

        </main>
    </div>

    <div id="ajax-loading-overlay">
        <div class="loader-card">

            <!-- Brand -->
            <div class="loader-brand">
                <div class="loader-brand-icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L3 7v5c0 5.25 3.75 10.15 9 11.35C17.25 22.15 21 17.25 21 12V7l-9-5z" />
                    </svg>
                </div>
                <div class="loader-brand-name">
                    PT. Al Amin Insurance
                    <span>Asuransi Jiwa Syariah</span>
                </div>
            </div>

            <!-- Spinner -->
            <div class="spinner-wrap">
                <div class="spin-track"></div>
                <div class="spin-ring"></div>
                <div class="spin-ring inner"></div>
                <div class="spin-center"></div>
            </div>

            <!-- Label -->
            <div class="loader-label">
                Memuat data<span class="dot">.</span><span class="dot">.</span><span class="dot">.</span>
            </div>

            <!-- Progress -->
            <div class="progress-track">
                <div class="progress-fill"></div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="AddModal" tabindex="-1" aria-labelledby="AddModalLabel" aria-hidden="true">
    </div>

    <div class="modal fade" id="EditModal" aria-modal="true" role="dialog" data-backdrop="static"
        data-keyboard="false">
    </div>

    <div class="modal fade" id="SubModal" aria-modal="true" role="dialog" data-backdrop="static"
        data-keyboard="false">
    </div>

    <div class="modal fade" id="ReffModal" aria-modal="true" role="dialog" data-backdrop="static"
        data-keyboard="false">
    </div>

    <div class="modal fade" id="SendModal" aria-modal="true" role="dialog" data-backdrop="static"
        data-keyboard="false">
    </div>

    @stack('scripts')

</body>

</html>
