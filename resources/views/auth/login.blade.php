<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PT. Al Amin Insurance — Login</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/login.css', 'resources/js/login.js'])
</head>

<body>

    <!-- LEFT PANEL -->
    <aside class="left-panel">
        <div class="dot-grid"></div>

        <div class="brand">
            <div class="brand-icon">🛡️</div>
            <div class="brand-text">
                <h1>PT. Al Amin Insurance</h1>
                <p>Asuransi Jiwa Syariah</p>
            </div>
        </div>

        <div class="hero">
            <div class="hero-badge">
                <span>✦</span> Terpercaya & Syariah Compliant
            </div>
            <h2>Sistem Manajemen <em>Asuransi</em> Terpadu</h2>
            <p>
                Kelola polis, klaim, tagihan, dan laporan dengan mudah dalam satu platform yang aman, andal, dan sesuai
                prinsip syariah.
            </p>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-num">4,823</div>
                <div class="stat-label">Polis Aktif</div>
                <div class="up">↑ 12% bulan ini</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">Rp 2,4M</div>
                <div class="stat-label">Premi Terkumpul</div>
                <div class="up">↑ 8.4%</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">142</div>
                <div class="stat-label">Klaim Pending</div>
                <div class="down">↓ 3.1%</div>
            </div>
        </div>
    </aside>

    <!-- RIGHT PANEL -->
    <main class="right-panel">
        <div class="login-box">
            <div class="login-header">
                <div class="welcome">Selamat Datang</div>
                <h3>Masuk ke Dashboard</h3>
                <p>Silakan masukkan kredensial Anda untuk mengakses sistem manajemen asuransi.</p>
            </div>

            <div class="alert error" id="alertBox" style="display:none;">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <span id="alertMsg">Username atau password salah. Silakan coba kembali.</span>
            </div>

            <form id="loginForm" method="POST" novalidate>
                @csrf
                <div class="form-group">
                    <label for="username">Username / Email</label>
                    <div class="input-wrap">
                        <span class="icon">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </span>
                        <input type="text" id="username" name="username" placeholder="Masukkan username atau email"
                            autocomplete="username" required />
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="icon">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" placeholder="Masukkan password"
                            autocomplete="current-password" required />
                        <button type="button" class="toggle-pw" id="togglePw"
                            title="Tampilkan / sembunyikan password">
                            <svg id="eyeIcon" width="16" height="16" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-meta">
                    <label class="remember">
                        <input type="checkbox" id="remember" /> Ingat saya
                    </label>
                    <a href="#" class="forgot">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login" id="loginBtn">
                    <span class="btn-text">Masuk</span>
                    <div class="spinner"></div>
                </button>
            </form>

            <div class="divider">atau</div>

            <button class="btn-sso">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1e62d4"
                    stroke-width="2">
                    <rect x="2" y="7" width="20" height="14" rx="2" />
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                </svg>
                Masuk dengan SSO Perusahaan
            </button>

            <div class="footer-note">
                Butuh bantuan? <a href="#">Hubungi IT Support</a>
            </div>
        </div>
    </main>

</body>

</html>
