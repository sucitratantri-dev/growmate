
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Admin Login — Growmate</title>

    <link rel="stylesheet"
          href="{{ asset('css/app.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/admin.css') }}">
</head>

<body class="gm-admin-login-body">

    <main class="gm-admin-login-card">

        <div class="gm-al-brand">

            <img
                src="{{ asset('images/logo-growmate-baru.png') }}"
                alt="Growmate"
            >

        </div>

        <div class="gm-al-heading">

            <h1>Welcome back, Admin.</h1>

            <p>
                Kelola dan awasi pertumbuhan Growmate.
            </p>

        </div>

        @if($errors->any())

            <div class="gm-al-error">

                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        <form
            method="POST"
            action="{{ url('/admin/login') }}"
        >

            @csrf

            <div class="gm-al-field">

                <label for="email">
                    Email Administrator
                </label>

                <div class="gm-al-input">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <rect x="3" y="5"
                              width="18" height="14" rx="2"/>

                        <path d="m3 6 9 7 9-7"/>

                    </svg>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@growmate.com"
                        autocomplete="username"
                        required
                    >

                </div>

            </div>

            <div class="gm-al-field">

                <label for="password">
                    Password
                </label>

                <div class="gm-al-input">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <rect x="4" y="10"
                              width="16" height="11" rx="2"/>

                        <path d="M8 10V6a4 4 0 018 0v4"/>

                    </svg>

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
                        class="gm-al-toggle"
                        onclick="toggleAdminPassword(this)"
                        aria-pressed="false"
                    >
                        Lihat
                    </button>

                </div>

            </div>

            <button
                type="submit"
                class="gm-al-submit"
            >

                Masuk ke Admin Center

                <span>→</span>

            </button>

        </form>

        <a href="{{ route('home') }}"
           class="gm-al-back">

            ← Kembali ke website

        </a>

        <div class="gm-al-footer">

            RESTRICTED ACCESS · ADMIN ONLY

        </div>

    </main>

    <script>

        function toggleAdminPassword(button) {

            const input =
                document.getElementById('password');

            const hidden =
                input.type === 'password';

            input.type = hidden ? 'text' : 'password';

            button.textContent =
                hidden ? 'Tutup' : 'Lihat';

            button.setAttribute(
                'aria-pressed',
                String(hidden)
            );

        }

    </script>

</body>

</html>
