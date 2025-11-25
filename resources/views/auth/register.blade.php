<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Register — Buat Akun</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg1: #0f172a;
            --bg2: #071128;
            --glass: rgba(255, 255, 255, 0.04);
            --accent: #60a5fa;
            --accent2: #6ee7b7;
            --muted: #94a3b8;
            --danger: #fb7185;
            --radius: 16px;
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.45);
            font-family: 'Inter', sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: radial-gradient(900px 600px at 10% 20%, rgba(120, 100, 255, 0.15), transparent),
                linear-gradient(180deg, var(--bg1), var(--bg2));
            color: white;
        }

        .card {
            width: 100%;
            max-width: 450px;
            padding: 32px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0.02));
            border-radius: var(--radius);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: var(--shadow);
        }

        h2 {
            margin: 0 0 6px;
            font-weight: 700;
            font-size: 28px;
        }

        .sub {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 14px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            background: var(--glass);
            color: white;
            font-size: 15px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 4px;
        }

        .primary {
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            color: #042f1f;
        }

        .small {
            font-size: 13px;
            color: var(--muted);
            text-align: center;
            margin-top: 16px;
        }

        .error {
            color: var(--danger);
            font-size: 13px;
            display: none;
            margin-bottom: 10px;
        }

        a {
            color: var(--accent2);
            text-decoration: none;
        }

        .toggle {
            position: absolute;
            right: 10px;
            top: 10px;
            background: transparent;
            border: 0;
            color: var(--muted);
            cursor: pointer;
        }

        .pw-wrapper {
            position: relative;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Buat Akun</h2>
        <p class="sub">Daftar untuk mulai menggunakan aplikasi.</p>

        <form id="registerForm" method="POST" action="{{ route('register.post') }}" novalidate>
            @csrf

            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="username" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="contoh@domain.com" required>

            <label for="password">Kata sandi</label>
            <div class="pw-wrapper">
                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                <button type="button" id="togglePwd" class="toggle">👁️</button>
            </div>

            <div id="error" class="error"></div>

            <button type="submit" class="btn primary">Daftar</button>

            <p class="small">
                Sudah punya akun? <a href="{{ route('login.index') }}">Masuk</a>
            </p>
        </form>
    </div>

    <script>
        const form = document.getElementById('registerForm');
        const errorEl = document.getElementById('error');
        const pwd = document.getElementById('password');
        const toggle = document.getElementById('togglePwd');

        toggle.addEventListener('click', () => {
            if (pwd.type === 'password') {
                pwd.type = 'text';
                toggle.textContent = '🙈';
            } else {
                pwd.type = 'password';
                toggle.textContent = '👁️';
            }
        });

        form.addEventListener('submit', (e) => {
            errorEl.style.display = 'none';

            const email = document.getElementById('email').value.trim();
            const username = document.getElementById('username').value.trim();
            const password = pwd.value;

            if (!email || !username || !password) {
                e.preventDefault();
                showError('Semua field wajib diisi.');
                return;
            }

            if (password.length < 6) {
                e.preventDefault();
                showError('Kata sandi minimal 6 karakter.');
                return;
            }
        });

        function showError(msg) {
            errorEl.textContent = msg;
            errorEl.style.display = 'block';
        }
    </script>
</body>

</html>
