<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pengaduan::with('user')->latest();

        if ($cari = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                  ->orWhere('gedung', 'like', "%{$cari}%")
                  ->orWhere('ruangan', 'like', "%{$cari}%");
            });
        }

        if (in_array($request->query('status'), Pengaduan::STATUS, true)) {
            $query->where('status', $request->query('status'));
        }

        $pengaduan = $query->paginate(10)->withQueryString();

        return view('admin.pengaduan.index', compact('pengaduan'));
    }

    public function show(Pengaduan $pengaduan): View
    {
        $pengaduan->load('user');

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function update(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $data = $request->validate([
            'status'          => ['required', Rule::in(Pengaduan::STATUS)],
            'catatan_petugas' => ['nullable', 'string', 'max:1000'],
        ]);

        $pengaduan->update($data);

        return redirect()->route('admin.pengaduan.show', $pengaduan)
            ->with('sukses', 'Status laporan diperbarui.');
    }
}
