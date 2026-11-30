<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PT Dynagear Pandu Surabaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">

    <div class="min-h-screen flex flex-col justify-center items-center py-6 px-4">
        
        <!-- LOGO & NAMA PERUSAHAAN -->
        <div class="mb-6 text-center">
            <div class="flex justify-center mb-2">
                <img src="{{ asset('images/logo-dynagear.png') }}"
                     alt="PT Dynagear Pandu Surabaya"
                     class="h-16 sm:h-20 w-auto object-contain">
            </div>
            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mt-0.5">Power Transmission Specialist</p>
        </div>

        <!-- KARTU FORM LOGIN -->
        <div class="w-full max-w-md px-6 py-8 bg-white shadow-xl rounded-2xl border border-gray-100">
            
            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block font-medium text-xs sm:text-sm text-gray-700 mb-1">Alamat Email</label>
                    <input id="email" class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-green-500 focus:ring-green-500 py-2.5" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@delitech.co.id" />
                    @error('email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block font-medium text-xs sm:text-sm text-gray-700">Password</label>
                        @if (Route::has('password.request'))
                            <a class="text-xs text-green-600 hover:text-green-800 font-medium" href="{{ route('password.request') }}">
                                Lupa password?
                            </a>
                        @endif
                    </div>
                    <input id="password" class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-green-500 focus:ring-green-500 py-2.5" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                    @error('password')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 🛡️ CAPTCHA KONDISIONAL -->
                @if(session('login_failed_count', 0) >= 1)
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg space-y-2">
                        <label for="captcha" class="block font-bold text-xs text-amber-900">
                            🔒 Verifikasi Keamanan: {{ $captchaQuestion ?? '' }}
                        </label>
                        <input id="captcha" class="block w-full border-amber-300 rounded-lg shadow-sm text-sm focus:border-amber-500 focus:ring-amber-500 py-2" type="number" name="captcha" placeholder="Masukkan hasil angka di atas" required />
                        @error('captcha')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <span class="text-[10px] text-amber-700 block">Terdeteksi kesalahan login sebelumnya. Selesaikan verifikasi untuk melanjutkan.</span>
                    </div>
                @endif

                <!-- Remember Me -->
                <div class="flex items-center">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500 w-4 h-4" name="remember">
                        <span class="ms-2 text-xs sm:text-sm text-gray-600 font-medium">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Tombol Login -->
                <div>
                    <button type="submit" class="w-full py-3 px-4 bg-green-700 hover:bg-green-800 active:bg-green-900 text-white font-bold rounded-lg shadow-md transition duration-150 ease-in-out text-sm sm:text-base flex items-center justify-center gap-2">
                        <span>Masuk ke Sistem</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>

        </div>

        <!-- FOOTER INFO -->
        <div class="mt-6 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} PT Dynagear Pandu Surabaya. All rights reserved.
        </div>

    </div>

</body>
</html>