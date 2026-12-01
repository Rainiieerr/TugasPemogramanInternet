<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    /** Riwayat laporan milik mahasiswa yang login. */
    public function index(Request $request): View
    {
        $pengaduan = Pengaduan::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        $jumlah = Pengaduan::where('user_id', $request->user()->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('pengaduan.index', compact('pengaduan', 'jumlah'));
    }

    public function create(): View
    {
        return view('pengaduan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul'     => ['required', 'string', 'max:150'],
            'kategori'  => ['required', Rule::in(Pengaduan::KATEGORI)],
            'gedung'    => ['required', 'string', 'max:100'],
            'ruangan'   => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'foto'      => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create($data + [
            'user_id' => $request->user()->id,
            'status'  => 'diterima',
        ]);

        return redirect()->route('pengaduan.index')
            ->with('sukses', 'Laporan berhasil dikirim.');
    }

    public function show(Request $request, Pengaduan $pengaduan): View
    {
        abort_unless($pengaduan->user_id === $request->user()->id, 403);

        return view('pengaduan.show', compact('pengaduan'));
    }
}
