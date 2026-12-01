<x-sidebar-layout title="Riwayat Laporan">
    <div class="flex flex-col gap-7">
        <div>
            <h1 class="text-[28px] font-bold">Riwayat Laporan</h1>
            <p class="mt-1 text-[15px] text-[#5B6675]">Pantau status semua laporan yang Anda kirim.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            @foreach ([['diterima', '#17458F'], ['diproses', '#7A4B00'], ['selesai', '#14532D']] as [$st, $warna])
                <div class="rounded-xl border border-[#D9DFE7] bg-white px-6 py-5">
                    <div class="text-sm text-[#5B6675]">{{ ucfirst($st) }}</div>
                    <div class="text-[32px] font-bold" style="color: {{ $warna }}">{{ $jumlah[$st] ?? 0 }}</div>
                </div>
            @endforeach
        </div>

        <div class="overflow-x-auto rounded-xl border border-[#D9DFE7] bg-white">
            <table class="w-full min-w-[640px] border-collapse text-left">
                <thead class="bg-[#F5F7FA] text-[13px] font-semibold text-[#5B6675]">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduan as $p)
                        <tr class="border-t border-[#D9DFE7]">
                            <td class="px-4 py-3.5 text-sm text-[#5B6675]">{{ $p->kode }}</td>
                            <td class="px-4 py-3.5 text-[15px] font-semibold">
                                <a href="{{ route('pengaduan.show', $p) }}" class="hover:underline">{{ $p->judul }}</a>
                            </td>
                            <td class="px-4 py-3.5 text-[15px]">{{ $p->lokasi }}</td>
                            <td class="px-4 py-3.5 text-[15px]">{{ $p->created_at->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3.5"><x-status-badge :status="$p->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-[15px] text-[#5B6675]">
                                Belum ada laporan. <a href="{{ route('pengaduan.create') }}" class="font-semibold text-[#1F5FBF] underline">Buat pengaduan pertama</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $pengaduan->links() }}
    </div>
</x-sidebar-layout>
