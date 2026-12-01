<x-sidebar-layout title="Semua Laporan">
    <div class="flex flex-col gap-7">
        <div>
            <h1 class="text-[28px] font-bold">Semua Laporan</h1>
            <p class="mt-1 text-[15px] text-[#5B6675]">Tinjau laporan masuk dan perbarui statusnya.</p>
        </div>

        <form method="GET" class="flex flex-wrap gap-3">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau lokasi" aria-label="Cari laporan"
                   class="h-11 min-w-[220px] flex-1 rounded-lg border border-[#8A94A3] px-3 text-[15px] focus:border-[#1F5FBF] focus:ring-[#1F5FBF]">
            <select name="status" aria-label="Filter status" class="h-11 rounded-lg border border-[#8A94A3] bg-white px-3 text-[15px]">
                <option value="">Semua status</option>
                @foreach (\App\Models\Pengaduan::STATUS as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button type="submit" class="h-11 rounded-lg bg-[#1F5FBF] px-6 text-[15px] font-semibold text-white hover:bg-[#194E9C]">Terapkan</button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-[#D9DFE7] bg-white">
            <table class="w-full min-w-[760px] border-collapse text-left">
                <thead class="bg-[#F5F7FA] text-[13px] font-semibold text-[#5B6675]">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Pelapor</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengaduan as $p)
                        <tr class="border-t border-[#D9DFE7]">
                            <td class="px-4 py-3.5 text-sm text-[#5B6675]">{{ $p->kode }}</td>
                            <td class="px-4 py-3.5 text-[15px] font-semibold">{{ $p->judul }}</td>
                            <td class="px-4 py-3.5 text-[15px]">{{ $p->user->name }}</td>
                            <td class="px-4 py-3.5 text-[15px]">{{ $p->lokasi }}</td>
                            <td class="px-4 py-3.5"><x-status-badge :status="$p->status" /></td>
                            <td class="px-4 py-3.5">
                                <a href="{{ route('admin.pengaduan.show', $p) }}" class="text-sm font-semibold text-[#1F5FBF] underline">Tindak lanjut</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-[15px] text-[#5B6675]">Tidak ada laporan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $pengaduan->links() }}
    </div>
</x-sidebar-layout>
