<x-guest-layout>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

    <style>
        /* Background global dengan gambar */
        body {
            background: url("{{ asset('images/bg-login.png') }}") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            color: #fff;
            position: relative;
            margin: 0;
        }

        /* Overlay agar tulisan tetap terbaca */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.65); /* Layer gelap transparan */
            z-index: 0;
        }

        /* Login container */
        .login-card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            border-radius: 14px;
            padding: 1.4rem;
            max-width: 320px;
            margin: 40px auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
            animation: fadeInDown 0.8s ease-in-out;
        }

        /* Logo */
        .login-card img {
            width: 85px;
            display: block;
            margin: 0 auto 10px auto;
        }

        /* Title */
        .login-title {
            font-weight: 700;
            font-size: 1.2rem;
            color: #fff;
            text-align: center;
            margin-bottom: 3px;
        }

        /* Subtitle */
        .login-subtitle {
            text-align: center;
            color: #e0e7ff;
            font-size: 0.78rem;
            margin-bottom: 15px;
        }

        /* Input wrapper */
        .form-group {
            margin-bottom: 10px;
        }

        label {
            font-size: 0.75rem;
            font-weight: 500;
            color: #f1f5f9;
            margin-bottom: 3px;
            display: block;
        }

        /* Input field */
        .form-control {
            width: 100%;
            border-radius: 7px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            padding: 8px 10px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: #dbeafe;
            font-size: 0.8rem;
        }

        .form-control:focus {
            border-color: #60a5fa;
            background: rgba(255, 255, 255, 0.2);
            outline: none;
            box-shadow: 0 0 6px rgba(96, 165, 250, 0.6);
        }

        /* Checkbox */
        .form-check {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 8px 0;
        }

        .form-check-label {
            font-size: 0.75rem;
            color: #f1f5f9;
        }

        /* Button */
        .btn-primary {
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
            border: none;
            border-radius: 7px;
            padding: 8px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 0.85rem;
            margin-top: 8px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            transform: scale(1.03);
        }

        /* Forgot password & register link */
        .forgot-password,
        .register-link {
            text-align: center;
            margin-top: 7px;
            font-size: 0.75rem;
            color: #dbeafe;
        }

        .forgot-password a,
        .register-link a {
            color: #bfdbfe;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot-password a:hover,
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="login-card animate__animated animate__fadeInDown">
        <!-- Logo -->
        <div class="text-center">
            <img src="{{ asset('images/logo-travel.png') }}" alt="Logo">
        </div>

        <!-- Title -->
        <h2 class="login-title">Selamat Datang di <br> ZTRAVEL</h2>
        <p class="login-subtitle">Login untuk memesan tiket perjalanan Anda</p>

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="form-group">
                <label for="email">{{ __('Email') }}</label>
                <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email')" placeholder="Masukkan email Anda" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="text-danger mt-2" />
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">{{ __('Password') }}</label>
                <x-text-input id="password" class="form-control" type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="text-danger mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label for="remember_me" class="form-check-label">{{ __('Ingat saya') }}</label>
            </div>

            <!-- Forgot Password -->
            @if (Route::has('password.request'))
                <div class="forgot-password">
                    <a href="{{ route('password.request') }}">{{ __('Lupa password?') }}</a>
                </div>
            @endif

            <!-- Submit -->
            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>

        <!-- Register Link -->
        <div class="register-link mt-2">
            <p>Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a></p>
        </div>
    </div>
</x-guest-layout>
