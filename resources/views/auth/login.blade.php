<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | YUJIKA MART</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f1;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 560px;
            display: flex;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.10);
        }

        .login-left {
            width: 45%;
            background: #174d36;
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .brand span {
            color: #b9e5a5;
        }

        .login-left h2 {
            font-size: 27px;
            line-height: 1.4;
            margin-bottom: 15px;
        }

        .login-left p {
            color: #d6e8dc;
            font-size: 14px;
            line-height: 1.8;
        }

        .login-right {
            width: 55%;
            padding: 65px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            color: #174d36;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #238052;
            box-shadow: 0 0 0 3px rgba(35, 128, 82, 0.10);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 75px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #238052;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #1d7049;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #145536;
        }

        .error-message {
            background: #fdeaea;
            color: #b42318;
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .success-message {
            background: #e8f7ed;
            color: #176b37;
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #999;
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .login-container {
                max-width: 430px;
            }

            .login-left {
                display: none;
            }

            .login-right {
                width: 100%;
                padding: 45px 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-left">
            <div class="brand">YUJIKA <span>MART</span></div>

            <h2>Selamat Datang di Sistem Informasi YUJIKA MART</h2>

            <p>
                Sistem pengelolaan toko yang membantu mengatur
                persediaan barang, transaksi penjualan, dan laporan
                secara lebih mudah dan terstruktur.
            </p>
        </div>

        <div class="login-right">

            <h2>Login Akun</h2>

            <p class="subtitle">
                Silakan masukkan email dan password Anda.
            </p>

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" autocomplete="off">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}"
                        autocomplete="off"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password Anda"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Sistem
                </button>
            </form>

            <div class="footer">
                &copy; {{ date('Y') }} YUJIKA MART. All Rights Reserved.
            </div>

        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Sembunyikan';
            } else {
                password.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>

</body>
</html>