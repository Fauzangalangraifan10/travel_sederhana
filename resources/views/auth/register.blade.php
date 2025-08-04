<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-800 via-indigo-700 to-purple-800 p-6">
        <div class="relative w-full max-w-md bg-white/20 backdrop-blur-2xl border border-white/30 rounded-3xl shadow-2xl p-8 transition-all duration-500 hover:shadow-purple-500/50 hover:scale-[1.03]">

            <!-- Glow Effect -->
            <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-400 to-cyan-400 rounded-3xl blur opacity-20 animate-pulse"></div>

            <!-- Content -->
            <div class="relative z-10">
                <!-- Logo -->
                <div class="flex justify-center mb-4">
                    <x-application-logo class="w-16 h-16 text-white" />
                </div>

                <!-- Title -->
                <div class="text-center mb-6">
                    <h2 class="text-3xl font-extrabold text-white drop-shadow-md">
                        ✈️ Daftar Akun Travel
                    </h2>
                    <p class="text-blue-200 mt-2 text-sm">
                        Mulai perjalanan Anda dengan pengalaman terbaik
                    </p>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Name -->
                    <div>
                        <x-input-label for="name" :value="__('Nama Lengkap')" class="text-blue-100"/>
                        <x-text-input id="name"
                            class="block mt-1 w-full rounded-lg border border-white/20 bg-white/10 text-white placeholder-gray-300 focus:border-cyan-400 focus:ring focus:ring-cyan-400/50 transition-all"
                            type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-300" />
                    </div>

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-blue-100"/>
                        <x-text-input id="email"
                            class="block mt-1 w-full rounded-lg border border-white/20 bg-white/10 text-white placeholder-gray-300 focus:border-cyan-400 focus:ring focus:ring-cyan-400/50 transition-all"
                            type="email" name="email" :value="old('email')" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-blue-100"/>
                        <x-text-input id="password"
                            class="block mt-1 w-full rounded-lg border border-white/20 bg-white/10 text-white placeholder-gray-300 focus:border-cyan-400 focus:ring focus:ring-cyan-400/50 transition-all"
                            type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-blue-100"/>
                        <x-text-input id="password_confirmation"
                            class="block mt-1 w-full rounded-lg border border-white/20 bg-white/10 text-white placeholder-gray-300 focus:border-cyan-400 focus:ring focus:ring-cyan-400/50 transition-all"
                            type="password" name="password_confirmation" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-300" />
                    </div>

                    <!-- Button -->
                    <div class="flex items-center justify-between mt-6">
                        <a href="{{ route('login') }}"
                            class="text-sm text-blue-200 hover:text-cyan-400 transition duration-300">
                            Sudah punya akun?
                        </a>

                        <button type="submit"
                            class="px-6 py-2 bg-gradient-to-r from-cyan-400 to-blue-600 text-white font-semibold rounded-lg shadow-lg hover:from-cyan-500 hover:to-blue-700 transform hover:scale-105 transition duration-500">
                            Daftar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
