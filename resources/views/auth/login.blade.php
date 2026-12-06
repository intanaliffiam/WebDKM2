<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#064b3d">

    <title>Login Pengelola | Masjid Al-Mujahidin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="{{ asset('assets/css/login.css') }}">
</head>

<body>

    <main class="login-container">

        <!-- BAGIAN KIRI -->
        <section class="login-visual">

            <div class="visual-decoration decoration-one"></div>
            <div class="visual-decoration decoration-two"></div>
            <div class="visual-decoration decoration-three"></div>

            <div class="visual-content">

                <div class="mosque-logo">
                    <svg viewBox="0 0 64 64" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M32 5C25 5 20 11 20 18C20 25 25 30 32 30C35 30 38 29 40 27C37 29 34 30 31 29C24 27 21 20 24 14C26 9 30 6 36 6C35 5 34 5 32 5Z"
                              fill="currentColor"/>
                        <path d="M12 52V38L32 25L52 38V52H12Z"
                              stroke="currentColor" stroke-width="2.5"
                              stroke-linejoin="round"/>
                        <path d="M24 52V42C24 37 28 34 32 34C36 34 40 37 40 42V52"
                              stroke="currentColor" stroke-width="2.5"/>
                        <path d="M7 52H57" stroke="currentColor"
                              stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </div>

                <span class="visual-label">
                    SISTEM INFORMASI DKM
                </span>

                <h1>
                    Masjid<br>
                    <span>Al-Mujahidin</span>
                </h1>

                <div class="gold-divider">
                    <span></span>
                    <i></i>
                    <span></span>
                </div>

                <p class="visual-description">
                    Membangun pengelolaan masjid yang lebih
                    transparan, terorganisir, dan terintegrasi
                    melalui teknologi informasi.
                </p>

                <div class="visual-footer">
                    <div class="footer-line"></div>
                    <span>Pelayanan Umat, Amanah Bersama</span>
                </div>

            </div>

            <div class="visual-bottom">
                <span>MASJID AL-MUJAHIDIN</span>
                <span>EST. SISTEM INFORMASI DKM</span>
            </div>

        </section>


        <!-- BAGIAN KANAN -->
        <section class="login-panel">

            <div class="login-content">

                <div class="mobile-brand">
                    <div class="mobile-logo">☪</div>
                    <span>MASJID AL-MUJAHIDIN</span>
                </div>

                <div class="form-heading">

                    <div class="heading-badge">
                        <span class="status-dot"></span>
                        PORTAL PENGELOLA
                    </div>

                    <h2>Selamat Datang</h2>

                    <p>
                        Silakan masuk menggunakan akun pengelola
                        untuk mengakses sistem informasi masjid.
                    </p>

                </div>


                @if(session('success'))
                    <div class="alert alert-success" role="status">
                        <span class="alert-icon">✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif


                @if($errors->any())
                    <div class="alert alert-error" role="alert">
                        <span class="alert-icon">!</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif


                <form
                    id="loginForm"
                    action="{{ route('login.process') }}"
                    method="POST"
                >

                    @csrf

                    <div class="form-group">

                        <label for="email">
                            Alamat Email
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="3" y="5" width="18" height="14"
                                          rx="2" stroke="currentColor"
                                          stroke-width="1.7"/>
                                    <path d="M4 7L12 13L20 7"
                                          stroke="currentColor"
                                          stroke-width="1.7"
                                          stroke-linecap="round"/>
                                </svg>
                            </span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="nama@email.com"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                                autofocus
                            >

                        </div>

                    </div>


                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <rect x="4" y="10" width="16"
                                          height="11" rx="2"
                                          stroke="currentColor"
                                          stroke-width="1.7"/>
                                    <path d="M8 10V7C8 4.8 9.8 3 12 3C14.2 3 16 4.8 16 7V10"
                                          stroke="currentColor"
                                          stroke-width="1.7"/>
                                </svg>
                            </span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                            >
                                <svg id="eyeIcon" viewBox="0 0 24 24"
                                     fill="none">
                                    <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"
                                          stroke="currentColor"
                                          stroke-width="1.7"/>
                                    <circle cx="12" cy="12" r="3"
                                            stroke="currentColor"
                                            stroke-width="1.7"/>
                                </svg>
                            </button>

                        </div>

                    </div>


                    <button type="submit" class="login-button"
                            id="loginButton">

                        <span class="button-text">
                            Masuk ke Dashboard
                        </span>

                        <span class="button-arrow">→</span>

                        <span class="button-loader"></span>

                    </button>

                </form>


                <div class="security-information">

                    <div class="security-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 3L19 6V11C19 16 16 19 12 21C8 19 5 16 5 11V6L12 3Z"
                                  stroke="currentColor"
                                  stroke-width="1.7"/>
                            <path d="M9 12L11 14L15 10"
                                  stroke="currentColor"
                                  stroke-width="1.7"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <p>
                        Halaman ini khusus untuk Admin Konten,
                        Bendahara, dan Ketua DKM.
                        Akun diberikan oleh administrator sistem.
                    </p>

                </div>


                <div class="login-footer">

                    <div class="footer-separator"></div>

                    <p>
                        © {{ date('Y') }} Masjid Al-Mujahidin
                    </p>

                    <span>
                        Sistem Informasi Dewan Kemakmuran Masjid
                    </span>

                </div>

            </div>

        </section>

    </main>

    <script src="{{ asset('assets/js/login.js') }}" defer></script>

</body>
</html>
