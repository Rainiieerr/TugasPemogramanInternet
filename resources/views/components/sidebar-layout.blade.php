@props(['title' => 'LaporFasilitas'])
@php
    $isAdmin = auth()->user()->role === 'admin';
    $links = $isAdmin
        ? [['Semua Laporan', route('admin.pengaduan.index'), request()->routeIs('admin.pengaduan.*')]]
        : [
            ['Buat Pengaduan', route('pengaduan.create'), request()->routeIs('pengaduan.create')],
            ['Riwayat Laporan', route('pengaduan.index'), request()->routeIs('pengaduan.index', 'pengaduan.show')],
        ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - LaporFasilitas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F7FA] font-sans text-[#1B2430] antialiased lg:flex">
    <aside class="w-full shrink-0 bg-[#14206F] p-4 text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-60 lg:flex-col lg:gap-6">
        <div class="px-4 text-lg font-bold">LaporFasilitas</div>
        <nav class="mt-3 flex flex-col gap-1 lg:mt-0">
            @foreach ($links as [$label, $url, $aktif])
                <a href="{{ $url }}"
                   class="block rounded-lg px-4 py-3 text-[15px] {{ $aktif ? 'bg-[#FFD21F] font-semibold text-[#14206F]' : 'hover:bg-white/10' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="mt-4 border-t border-[#3B4AA0] px-4 pt-3 lg:mt-auto">
            <div class="text-sm font-semibold">{{ auth()->user()->name }}</div>
            <div class="text-[13px] text-[#CDD3F5]">{{ $isAdmin ? 'Administrator' : 'Mahasiswa' }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="text-sm underline">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="min-w-0 flex-1 p-6 lg:p-10">
        @if (session('sukses'))
            <div class="mb-6 rounded-lg border border-[#14532D]/20 bg-[#DDF3E4] px-4 py-3 text-sm font-medium text-[#14532D]" role="status">
                {{ session('sukses') }}
            </div>
        @endif
        {{ $slot }}
    </main>
</body>
</html>