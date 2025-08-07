<x-guest-layout>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

    <style>
        /* Background dengan gambar */
        body {
            background: url("{{ asset('images/bg-login.png') }}") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            color: #fff;
            margin: 0;
            position: relative;
        }

        /* Overlay agar lebih kontras */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.65);
            z-index: 0;
        }

        /* Container form register */
        .register-card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(14px);
            border-radius: 12px;
            padding: 1.2rem;
            max-width: 300px;
            margin: 40px auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.35);
            animation: fadeInDown 0.8s ease-in-out;
            text-align: center;
        }

        /* Logo */
        .register-card img {
            width: 75px;
            display: block;
            margin: 0 auto 10px auto;
        }

        /* Title */
        .register-title {
            font-weight: 600;
            font-size: 1.2rem;
            color: #fff;
            margin-bottom: 4px;
        }

        /* Subtitle */
        .register-subtitle {
            color: #e0e7ff;
            font-size: 0.78rem;
            margin-bottom: 14px;
        }

        /* Label */
        label {
            font-size: 0.75rem;
            font-weight: 500;
            color: #f1f5f9;
            margin-bottom: 3px;
            display: block;
            text-align: left;
        }

        /* Input field */
        .form-control {
            width: 100%;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            padding: 8px 10px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: #dbeafe;
        }

        .form-control:focus {
            border-color: #60a5fa;
            background: rgba(255, 255, 255, 0.2);
            outline: none;
            box-shadow: 0 0 4px rgba(96, 165, 250, 0.6);
        }

        /* Button */
        .btn-primary {
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
            border: none;
            border-radius: 6px;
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

        /* Link ke login */
        .login-link {
            margin-top: 10px;
            font-size: 0.78rem;
            color: #dbeafe;
        }

        .login-link a {
            color: #38bdf8;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="register-card animate__animated animate__fadeInDown">
        <!-- Logo -->
        <img src="{{ asset('images/logo-travel.png') }}" alt="Logo">

        <!-- Title -->
        <h2 class="register-title">Daftar Akun ZTRAVEL</h2>
        <p class="register-subtitle">Mulai perjalanan Anda dengan pengalaman terbaik</p>

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="name">{{ __('Nama Lengkap') }}</label>
                <x-text-input id="name" class="form-control" type="text" name="name" :value="old('name')" placeholder="Masukkan nama lengkap" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="text-danger mt-2" />
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">{{ __('Email') }}</label>
                <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email')" placeholder="Masukkan email" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="text-danger mt-2" />
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">{{ __('Password') }}</label>
                <x-text-input id="password" class="form-control" type="password" name="password" placeholder="Buat password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="text-danger mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="password_confirmation">{{ __('Konfirmasi Password') }}</label>
                <x-text-input id="password_confirmation" class="form-control" type="password" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="text-danger mt-2" />
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-primary">Daftar</button>
        </form>

        <!-- Login Link -->
        <div class="login-link">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk Sekarang</a></p>
        </div>
    </div>
</x-guest-layout>
