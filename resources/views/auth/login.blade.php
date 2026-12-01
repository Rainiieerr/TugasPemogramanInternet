<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - LaporFasilitas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans text-[#1B2430] antialiased lg:flex">
    <section class="flex flex-1 flex-col justify-center gap-5 bg-[#1E2FA8] p-10 text-white lg:p-[72px]">
        <div class="flex items-center gap-4">
    <span class="flex h-20 w-20 items-center justify-center rounded-full bg-white p-2">
        <img src="{{ asset('logo unud.png') }}" alt="Logo Universitas Udayana" class="h-full w-full object-contain">
    </span>
    <span class="text-xl font-bold">UnudLapor</span>
</div>
        <h1 class="max-w-[480px] text-4xl font-bold leading-tight lg:text-[44px]">Laporkan kerusakan fasilitas kampus dengan mudah.</h1>
        <p class="max-w-[440px] text-lg leading-relaxed">Kirim laporan, pantau statusnya, dan lihat saat perbaikan selesai.</p>
    </section>

    <section class="flex items-center justify-center bg-white p-10 lg:w-[520px] lg:shrink-0">
        <form method="POST" action="{{ route('login') }}" class="flex w-full flex-col gap-5">
            @csrf
            <div>
                <h2 class="text-[28px] font-bold">Masuk</h2>
                <p class="mt-1 text-[15px] text-[#5B6675]">Gunakan akun kampus Anda.</p>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-sm font-semibold">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       placeholder="nama@kampus.ac.id"
                       class="h-11 w-full rounded-lg border border-[#8A94A3] px-3 text-[15px] focus:border-[#1E2FA8] focus:ring-[#1E2FA8]">
                @error('email') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-sm font-semibold">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="h-11 w-full rounded-lg border border-[#8A94A3] px-3 text-[15px] focus:border-[#1E2FA8] focus:ring-[#1E2FA8]">
                @error('password') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="rounded border-[#8A94A3]"> Ingat saya
            </label>

            <button type="submit" class="h-11 rounded-lg bg-[#1E2FA8] text-[15px] font-semibold text-white hover:bg-[#172380]">Masuk</button>

            <p class="text-sm text-[#5B6675]">Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#1E2FA8] underline">Daftar</a>
            </p>
        </form>
    </section>
</body>
</html>



