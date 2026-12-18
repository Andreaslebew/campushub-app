<?php

namespace App\Http\Controllers;

use App\Models\LaporanAkun;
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

        $laporanAkun = LaporanAkun::with('pelapor')
            ->where('terlapor_id', $pengguna->id)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.pengguna-detail', compact('pengguna', 'laporan', 'riwayatTindakan', 'laporanAkun'));
    }

    /**
     * Suspend langsung, atau suspend yang dijadwalkan dihapus setelah sejumlah hari.
     * Pengguna selalu diberi notifikasi dan bisa membanding selama akun belum dihapus.
     */
    public function tindak(Request $request, int $id): RedirectResponse
    {
        $pengguna = User::where('role', '!=', 'admin')->findOrFail($id);

        if ($pengguna->tidakAktif()) {
            return back()->withErrors(['tindakan' => __('app.c_akun_sudah_suspend')]);
        }

        $data = $request->validate([
            'tindakan' => ['required', Rule::in(['suspend', 'suspend_hapus'])],
            'alasan' => ['required', 'string', 'max:500'],
            'tenggang_hari' => ['required_if:tindakan,suspend_hapus', 'nullable', 'integer', 'between:1,30'],
        ], [
            'alasan.required' => __('app.c_alasan_wajib'),
            'tenggang_hari.required_if' => __('app.c_tenggang_wajib'),
            'tenggang_hari.between' => __('app.c_tenggang_rentang'),
        ]);

        $hapusPada = $data['tindakan'] === 'suspend_hapus'
            ? now()->addDays((int) $data['tenggang_hari'])
            : null;

        DB::transaction(function () use ($pengguna, $data, $hapusPada) {
            $pengguna->forceFill([
                'status_akun' => 'suspend',
                'alasan_tindakan' => $data['alasan'],
            ])->save();

            $tindakan = TindakanModerasi::create([
                'user_id' => $pengguna->id,
                'jenis' => TindakanModerasi::JENIS_SUSPEND,
                'alasan' => $data['alasan'],
                'status' => TindakanModerasi::STATUS_BERLAKU,
                'hapus_pada' => $hapusPada,
            ]);

            $pesan = 'Akunmu telah disuspend oleh admin. Alasan: '.$data['alasan'];
            $pesan .= $hapusPada
                ? " Akun akan dihapus pada {$tindakan->waktuHapus()}. Kamu bisa mengajukan banding sebelum waktu tersebut."
                : ' Kamu bisa mengajukan banding.';

            Notifikasi::kirim(
                $pengguna,
                Notifikasi::TIPE_PERINGATAN,
                $pesan,
                tindakanId: $tindakan->id,
            );
        });

        return back()->with('sukses', __('app.c_akun_disuspend_pesan', ['nama' => $pengguna->name]));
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
                    'hapus_pada' => null,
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

        return back()->with('sukses', __('app.c_akun_diaktifkan'));
    }
}