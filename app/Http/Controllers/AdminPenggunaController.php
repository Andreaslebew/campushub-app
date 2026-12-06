<?php

namespace App\Http\Controllers;

use App\Models\LaporanPost;
use App\Models\Notifikasi;
use App\Models\TindakanModerasi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            ->when(in_array($status, ['suspend', 'dihapus'], true), fn ($query) => $query->where('status_akun', $status))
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
            ->whereHas('post', fn ($query) => $query->withTrashed()->where('user_id', $pengguna->id))
            ->latest()
            ->take(10)
            ->get();

        $riwayatTindakan = TindakanModerasi::with('post')
            ->where('user_id', $pengguna->id)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.pengguna-detail', compact('pengguna', 'laporan', 'riwayatTindakan'));
    }

    /**
     * Menjalankan suspend atau hapus akun secara langsung. Pengguna tetap diberi notifikasi dan bisa membanding.
     */
    public function tindak(Request $request, int $id): RedirectResponse
    {
        $pengguna = User::where('role', '!=', 'admin')->findOrFail($id);

        if ($pengguna->tidakAktif()) {
            return back()->withErrors(['tindakan' => 'Akun ini sudah disuspend atau dihapus.']);
        }

        $data = $request->validate([
            'tindakan' => ['required', Rule::in(['suspend', 'hapus'])],
            'alasan' => ['required', 'string', 'max:500'],
        ], [
            'alasan.required' => 'Alasan wajib diisi.',
        ]);

        $hapus = $data['tindakan'] === 'hapus';

        DB::transaction(function () use ($pengguna, $data, $hapus) {
            $pengguna->forceFill([
                'status_akun' => $hapus ? 'dihapus' : 'suspend',
                'alasan_tindakan' => $data['alasan'],
            ])->save();

            $tindakan = TindakanModerasi::create([
                'user_id' => $pengguna->id,
                'jenis' => $hapus ? TindakanModerasi::JENIS_HAPUS_AKUN : TindakanModerasi::JENIS_SUSPEND,
                'alasan' => $data['alasan'],
            ]);

            Notifikasi::kirim(
                $pengguna,
                Notifikasi::TIPE_PERINGATAN,
                ($hapus ? 'Akunmu telah dihapus' : 'Akunmu telah disuspend').' oleh admin. Alasan: '.$data['alasan'],
                tindakanId: $tindakan->id,
            );
        });

        $aksi = $hapus ? 'dihapus' : 'disuspend';

        return back()->with('sukses', "Akun {$pengguna->name} {$aksi}. Pengguna sudah diberi tahu.");
    }

    public function aktifkan(int $id): RedirectResponse
    {
        $pengguna = User::where('role', '!=', 'admin')->findOrFail($id);

        DB::transaction(function () use ($pengguna) {
            TindakanModerasi::where('user_id', $pengguna->id)
                ->where('status', TindakanModerasi::STATUS_BERLAKU)
                ->whereIn('jenis', [TindakanModerasi::JENIS_SUSPEND, TindakanModerasi::JENIS_HAPUS_AKUN])
                ->update([
                    'status' => TindakanModerasi::STATUS_DIBATALKAN,
                    'diputuskan_pada' => now(),
                ]);

            $pengguna->forceFill([
                'status_akun' => 'aktif',
                'alasan_tindakan' => null,
            ])->save();

            Notifikasi::kirim(
                $pengguna,
                Notifikasi::TIPE_SISTEM,
                'Akunmu telah diaktifkan kembali oleh admin.',
            );
        });

        return back()->with('sukses', 'Akun diaktifkan kembali.');
    }
}