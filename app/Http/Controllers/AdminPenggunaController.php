<?php

namespace App\Http\Controllers;

use App\Models\LaporanPost;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminPenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $status = (string) $request->query('status');

        $pengguna = User::query()
            ->where('role', '!=', 'admin')
            ->denganJumlahLaporan()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('nim', 'like', "%{$q}%");
            }))
            ->when($status === 'suspend', fn ($query) => $query->where('status_akun', 'suspend'))
            ->when($status === 'peringatan', fn ($query) => $query->whereNotNull('tindakan_dijadwalkan'))
            ->orderByDesc('laporan_total')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pengguna', compact('pengguna', 'q', 'status'));
    }

    public function show(int $id): View
    {
        $pengguna = User::where('role', '!=', 'admin')->denganJumlahLaporan()->findOrFail($id);

        $laporan = LaporanPost::with('post')
            ->whereHas('post', fn ($query) => $query->where('user_id', $pengguna->id))
            ->latest()
            ->take(10)
            ->get();

        return view('admin.pengguna-detail', compact('pengguna', 'laporan'));
    }

    /**
     * Mengirim peringatan. Pengguna menerimanya sebagai notifikasi,
     * tindakan baru berjalan setelah batas waktu lewat.
     */
    public function peringatan(Request $request, int $id): RedirectResponse
    {
        $pengguna = User::where('role', '!=', 'admin')->findOrFail($id);

        if ($pengguna->status_akun === 'suspend') {
            return back()->withErrors(['tindakan' => 'Akun ini sedang disuspend.']);
        }

        $data = $request->validate([
            'tindakan' => ['required', Rule::in(['suspend', 'hapus'])],
            'alasan' => ['required', 'string', 'max:500'],
            'tenggang_hari' => ['required', 'integer', 'between:1,30'],
        ], [
            'alasan.required' => 'Alasan wajib diisi.',
            'tenggang_hari.between' => 'Tenggang waktu harus antara 1 sampai 30 hari.',
        ]);

        $pengguna->forceFill([
            'tindakan_dijadwalkan' => $data['tindakan'],
            'tindakan_pada' => now()->addDays((int) $data['tenggang_hari']),
            'alasan_tindakan' => $data['alasan'],
        ])->save();

        return back()->with('sukses', 'Peringatan dikirim. Pengguna menerimanya sebagai notifikasi.');
    }

    public function batalkanPeringatan(int $id): RedirectResponse
    {
        $pengguna = User::where('role', '!=', 'admin')->findOrFail($id);

        $pengguna->forceFill([
            'tindakan_dijadwalkan' => null,
            'tindakan_pada' => null,
            'alasan_tindakan' => null,
        ])->save();

        return back()->with('sukses', 'Peringatan dibatalkan.');
    }

    /**
     * Menjalankan tindakan, hanya setelah batas waktu peringatan lewat.
     */
    public function eksekusi(int $id): RedirectResponse
    {
        $pengguna = User::where('role', '!=', 'admin')->findOrFail($id);

        if (! $pengguna->tindakanJatuhTempo()) {
            return back()->withErrors(['tindakan' => 'Tindakan baru bisa dijalankan setelah batas waktu peringatan lewat.']);
        }

        $hapus = $pengguna->tindakan_dijadwalkan === 'hapus';
        $nama = $pengguna->name;

        $pengguna->jalankanTindakan();

        if ($hapus) {
            return redirect()->route('admin.pengguna')->with('sukses', "Akun {$nama} dihapus.");
        }

        return back()->with('sukses', "Akun {$nama} disuspend.");
    }

    public function aktifkan(int $id): RedirectResponse
    {
        $pengguna = User::where('role', '!=', 'admin')->findOrFail($id);

        $pengguna->forceFill([
            'status_akun' => 'aktif',
            'tindakan_dijadwalkan' => null,
            'tindakan_pada' => null,
            'alasan_tindakan' => null,
        ])->save();

        return back()->with('sukses', 'Akun diaktifkan kembali.');
    }
}