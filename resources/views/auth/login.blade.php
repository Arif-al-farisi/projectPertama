<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Login — Contoh Halaman</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg1: #0f172a;
            /* dark */
            --bg2: #071128;
            /* darker */
            --card: #0b1220;
            --accent: #6ee7b7;
            --muted: #94a3b8;
            --danger: #fb7185;
            --glass: rgba(255, 255, 255, 0.04);
            --radius: 14px;
            --shadow: 0 8px 30px rgba(2, 6, 23, 0.6);
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
        }

        * {
            box-sizing: border-box
        }

        html,
        body {
            height: 100%
        }

        body {
            margin: 0;
            min-height: 100%;
            background: radial-gradient(1000px 600px at 10% 10%, rgba(108, 99, 255, 0.12), transparent 10%),
                linear-gradient(180deg, var(--bg1) 0%, var(--bg2) 100%);
            color: #e6eef8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
        }

        .container {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 32px;
            align-items: center;
        }

        .hero {
            padding: 36px;
            border-radius: var(--radius);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            box-shadow: var(--shadow);
            min-height: 420px;
        }

        .hero h1 {
            font-size: 28px;
            margin: 0 0 10px
        }

        .hero p {
            margin: 0;
            color: var(--muted);
            line-height: 1.5
        }

        .card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            border-radius: 18px;
            padding: 28px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.04);
        }

        .brand {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 18px
        }

        .logo {
            height: 52px;
            width: 52px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), #60a5fa);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #042f1f
        }

        label {
            display: block;
            font-size: 13px;
            margin-bottom: 8px;
            color: #d6e9f4
        }

        input[type="text"],
        input[type="password"],
        input[type="email"] {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.04);
            background: var(--glass);
            color: inherit;
            font-size: 15px;
            outline: none
        }

        .field {
            margin-bottom: 14px
        }

        .row {
            display: flex;
            gap: 12px;
            align-items: center
        }

        .row.space {
            justify-content: space-between
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border-radius: 10px;
            border: 0;
            font-weight: 600;
            cursor: pointer
        }

        .btn-primary {
            background: linear-gradient(90deg, var(--accent), #60a5fa);
            color: #042f1f
        }

        .btn-ghost {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.04);
            color: var(--accent)
        }

        .small {
            font-size: 13px;
            color: var(--muted)
        }

        .muted {
            color: var(--muted)
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            margin: 18px 0;
            border-radius: 2px
        }

        .error {
            color: var(--danger);
            font-size: 13px;
            margin-top: 8px
        }

        .social {
            display: flex;
            gap: 10px
        }

        .social button {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.04);
            background: transparent
        }

        .footer {
            margin-top: 16px;
            font-size: 13px;
            text-align: center;
            color: var(--muted)
        }

        @media (max-width:900px) {
            .container {
                grid-template-columns: 1fr;
                max-width: 540px
            }

            .hero {
                order: 2
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <aside class="hero card">
            <div class="brand">
                <div class="logo">LA</div>
                <div>
                    <h2 style="margin:0">Selamat Datang di Aplikasi</h2>
                    <p class="small">Masuk untuk melanjutkan ke dashboard Anda. Jika belum punya akun, klik daftar.</p>
                </div>
            </div>

            <h1>Keamanan &amp; Akses</h1>
            <p class="muted" style="margin-top:12px">Contoh halaman login ini responsif, aksesibel, dan mudah
                dikustomisasi. Tambahkan sistem autentikasi server-side (OAuth, JWT, dsb.) sesuai kebutuhan.</p>

            <div class="divider"></div>

            <div class="small muted">Tips keamanan</div>
            <ul class="small" style="color:var(--muted);margin-top:8px;padding-left:18px">
                <li>Gunakan password unik dan panjang minimal 8 karakter.</li>
                <li>Aktifkan autentikasi dua faktor jika tersedia.</li>
                <li>Jangan simpan kata sandi pada komputer umum.</li>
            </ul>
        </aside>

        <main class="card">
            <form id="loginForm" novalidate method="GET" action="{{ route('login.post') }}">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                    <h3 style="margin:0">Masuk</h3>
                    <a href="#" class="small muted">Buat akun</a>
                </div>

                <div class="field">
                    <label for="email">Email atau username</label>
                    <input id="email" name="email" type="text" placeholder="contoh@domain.com" required />
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div style="position:relative">
                        <input id="password" name="password" type="password" placeholder="Masukkan kata sandi"
                            required />
                        <button type="button" id="togglePwd" aria-label="Tampilkan kata sandi"
                            style="position:absolute;right:8px;top:8px;background:transparent;border:0;color:var(--muted);cursor:pointer">👁️</button>
                    </div>
                </div>

                <div class="row space" style="margin-bottom:14px">
                    <label class="small" style="display:flex;align-items:center;gap:8px"><input type="checkbox"
                            id="remember" /> Ingat saya</label>
                    <a href="#" class="small muted">Lupa password?</a>
                </div>

                <div id="error" class="error" style="display:none"></div>

                <div style="display:flex;gap:12px;margin-top:6px">
                    <button class="btn btn-primary" type="submit">Masuk</button>
                    <button type="button" class="btn btn-ghost">Masuk dengan SSO</button>
                </div>

                <div class="divider"></div>

                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
                    <span class="small muted">Atau masuk dengan</span>
                    <div class="social" style="flex:1;margin-left:12px">
                        <button type="button" aria-label="Google">Google</button>
                        <button type="button" aria-label="GitHub">GitHub</button>
                    </div>
                </div>
                <button> <a href="{{ route('register.index') }}">register</a></button>

                <p class="footer">Dengan masuk, Anda menyetujui <a href="#"
                        style="color:var(--accent);text-decoration:none">Syarat &amp; Ketentuan</a>.</p>
            </form>
        </main>
    </div>

    <script>
        (function() {
            const form = document.getElementById('loginForm');
            const errorEl = document.getElementById('error');
            const pwd = document.getElementById('password');
            const toggle = document.getElementById('togglePwd');

            toggle.addEventListener('click', () => {
                if (pwd.type === 'password') {
                    pwd.type = 'text';
                    toggle.textContent = '🙈';
                    toggle.setAttribute('aria-label', 'Sembunyikan kata sandi');
                } else {
                    pwd.type = 'password';
                    toggle.textContent = '👁️';
                    toggle.setAttribute('aria-label', 'Tampilkan kata sandi');
                }
            });

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                errorEl.style.display = 'none';
                const email = document.getElementById('email').value.trim();
                const password = pwd.value;

                if (!email || !password) {
                    showError('Email/username dan kata sandi harus diisi.');
                    return;
                }
                if (password.length < 6) {
                    showError('Kata sandi minimal 6 karakter.');
                    return;
                }

                // Contoh: kirim data ke server (fetch). Di contoh ini kita hanya tampilkan alert.
                // Ganti URL dan metode sesuai backend Anda.
                alert('Form valid — kirim ke server (contoh).');
                form.reset();
            });

            function showError(msg) {
                errorEl.textContent = msg;
                errorEl.style.display = 'block';
            }
        })();
    </script>
</body>

</html>
