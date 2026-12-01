@php
    $input = 'h-11 w-full rounded-lg border border-[#8A94A3] bg-white px-3 text-[15px] focus:border-[#1F5FBF] focus:ring-[#1F5FBF]';
@endphp
<x-sidebar-layout title="Buat Pengaduan">
    <div class="flex flex-col gap-7">
        <div>
            <h1 class="text-[28px] font-bold">Buat Pengaduan Baru</h1>
            <p class="mt-1 text-[15px] text-[#5B6675]">Isi detail kerusakan agar petugas dapat menindaklanjuti dengan cepat.</p>
        </div>

        <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data"
              class="flex max-w-3xl flex-col gap-5 rounded-xl border border-[#D9DFE7] bg-white p-8">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="judul" class="text-sm font-semibold">Judul laporan</label>
                <input id="judul" name="judul" type="text" value="{{ old('judul') }}" required
                       placeholder="Contoh: AC ruang kelas tidak dingin" class="{{ $input }}">
                @error('judul') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-3">
                <div class="flex flex-col gap-1.5">
                    <label for="kategori" class="text-sm font-semibold">Kategori fasilitas</label>
                    <select id="kategori" name="kategori" required class="{{ $input }}">
                        <option value="">Pilih kategori</option>
                        @foreach (\App\Models\Pengaduan::KATEGORI as $k)
                            <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="gedung" class="text-sm font-semibold">Gedung</label>
                    <input id="gedung" name="gedung" type="text" value="{{ old('gedung') }}" required placeholder="Nama gedung" class="{{ $input }}">
                    @error('gedung') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="ruangan" class="text-sm font-semibold">Ruangan</label>
                    <input id="ruangan" name="ruangan" type="text" value="{{ old('ruangan') }}" required placeholder="Nomor ruangan" class="{{ $input }}">
                    @error('ruangan') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="deskripsi" class="text-sm font-semibold">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required placeholder="Jelaskan kondisi kerusakan"
                          class="w-full rounded-lg border border-[#8A94A3] p-3 text-[15px] focus:border-[#1F5FBF] focus:ring-[#1F5FBF]">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="foto" class="text-sm font-semibold">Foto kerusakan (opsional)</label>
                <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png"
                       class="rounded-lg border-2 border-dashed border-[#8A94A3] p-5 text-[15px] text-[#5B6675]">
                <p class="text-[13px] text-[#5B6675]">JPG atau PNG, maksimal 2 MB.</p>
                @error('foto') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('pengaduan.index') }}" class="flex h-11 items-center rounded-lg border border-[#8A94A3] px-6 text-[15px] font-semibold">Batal</a>
                <button type="submit" class="h-11 rounded-lg bg-[#1F5FBF] px-6 text-[15px] font-semibold text-white hover:bg-[#194E9C]">Kirim laporan</button>
            </div>
        </form>
    </div>
</x-sidebar-layout>
