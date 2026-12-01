<x-sidebar-layout :title="'Detail ' . $pengaduan->kode">
    <div class="flex flex-col gap-6">
        <a href="{{ route('admin.pengaduan.index') }}" class="text-sm font-semibold text-[#1F5FBF] underline">&larr; Kembali ke daftar</a>

        <div class="grid items-start gap-6 lg:grid-cols-[1fr_320px]">
            <div class="flex flex-col gap-5 rounded-xl border border-[#D9DFE7] bg-white p-8">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="text-sm text-[#5B6675]">{{ $pengaduan->kode }}</div>
                        <h1 class="text-2xl font-bold">{{ $pengaduan->judul }}</h1>
                    </div>
                    <x-status-badge :status="$pengaduan->status" />
                </div>

                <dl class="grid gap-4 text-[15px] sm:grid-cols-2">
                    <div><dt class="text-sm text-[#5B6675]">Pelapor</dt><dd class="font-semibold">{{ $pengaduan->user->name }}</dd></div>
                    <div><dt class="text-sm text-[#5B6675]">Kategori</dt><dd class="font-semibold">{{ $pengaduan->kategori }}</dd></div>
                    <div><dt class="text-sm text-[#5B6675]">Lokasi</dt><dd class="font-semibold">{{ $pengaduan->lokasi }}</dd></div>
                    <div><dt class="text-sm text-[#5B6675]">Tanggal</dt><dd class="font-semibold">{{ $pengaduan->created_at->translatedFormat('d M Y, H:i') }}</dd></div>
                </dl>

                <div>
                    <div class="text-sm text-[#5B6675]">Deskripsi</div>
                    <p class="mt-1 whitespace-pre-line text-[15px] leading-relaxed">{{ $pengaduan->deskripsi }}</p>
                </div>

                @if ($pengaduan->foto)
                    <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto kerusakan: {{ $pengaduan->judul }}" class="max-h-80 rounded-lg border border-[#D9DFE7] object-contain">
                @endif
            </div>

            <form method="POST" action="{{ route('admin.pengaduan.update', $pengaduan) }}"
                  class="flex flex-col gap-4 rounded-xl border border-[#D9DFE7] bg-white p-6">
                @csrf
                @method('PATCH')
                <h2 class="text-base font-bold">Tindak lanjut</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="status" class="text-sm font-semibold">Ubah status</label>
                    <select id="status" name="status" class="h-11 rounded-lg border border-[#8A94A3] bg-white px-3 text-[15px]">
                        @foreach (\App\Models\Pengaduan::STATUS as $s)
                            <option value="{{ $s }}" @selected(old('status', $pengaduan->status) === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="catatan_petugas" class="text-sm font-semibold">Catatan petugas</label>
                    <textarea id="catatan_petugas" name="catatan_petugas" rows="4" placeholder="Tambahkan catatan"
                              class="rounded-lg border border-[#8A94A3] p-3 text-[15px] focus:border-[#1F5FBF] focus:ring-[#1F5FBF]">{{ old('catatan_petugas', $pengaduan->catatan_petugas) }}</textarea>
                    @error('catatan_petugas') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="h-11 rounded-lg bg-[#1F5FBF] text-[15px] font-semibold text-white hover:bg-[#194E9C]">Simpan perubahan</button>
            </form>
        </div>
    </div>
</x-sidebar-layout>
