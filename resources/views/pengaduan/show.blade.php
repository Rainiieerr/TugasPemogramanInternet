<x-sidebar-layout :title="$pengaduan->kode">
    <div class="flex max-w-3xl flex-col gap-6">
        <a href="{{ route('pengaduan.index') }}" class="text-sm font-semibold text-[#1F5FBF] underline">&larr; Kembali ke riwayat</a>

        <div class="flex flex-col gap-5 rounded-xl border border-[#D9DFE7] bg-white p-8">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <div class="text-sm text-[#5B6675]">{{ $pengaduan->kode }}</div>
                    <h1 class="text-2xl font-bold">{{ $pengaduan->judul }}</h1>
                </div>
                <x-status-badge :status="$pengaduan->status" />
            </div>

            <dl class="grid gap-4 text-[15px] sm:grid-cols-3">
                <div><dt class="text-sm text-[#5B6675]">Kategori</dt><dd class="font-semibold">{{ $pengaduan->kategori }}</dd></div>
                <div><dt class="text-sm text-[#5B6675]">Lokasi</dt><dd class="font-semibold">{{ $pengaduan->lokasi }}</dd></div>
                <div><dt class="text-sm text-[#5B6675]">Tanggal</dt><dd class="font-semibold">{{ $pengaduan->created_at->translatedFormat('d M Y') }}</dd></div>
            </dl>

            <div>
                <div class="text-sm text-[#5B6675]">Deskripsi</div>
                <p class="mt-1 whitespace-pre-line text-[15px] leading-relaxed">{{ $pengaduan->deskripsi }}</p>
            </div>

            @if ($pengaduan->foto)
                <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto kerusakan: {{ $pengaduan->judul }}" class="max-h-80 rounded-lg border border-[#D9DFE7] object-contain">
            @endif

            <div class="rounded-lg bg-[#F5F7FA] p-4">
                <div class="text-sm font-semibold">Catatan petugas</div>
                <p class="mt-1 text-[15px] text-[#5B6675]">{{ $pengaduan->catatan_petugas ?: 'Belum ada catatan.' }}</p>
            </div>
        </div>
    </div>
</x-sidebar-layout>
