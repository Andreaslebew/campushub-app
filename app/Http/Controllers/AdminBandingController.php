<?php

namespace App\Http\Controllers;

use App\Models\BandingLampiran;
use App\Models\KomentarPost;
use App\Models\Notifikasi;
use App\Models\Post;
use App\Models\TindakanModerasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AdminBandingController extends Controller
{
    private const STATUS = [
        TindakanModerasi::BANDING_MENUNGGU,
        TindakanModerasi::BANDING_DITERIMA,
        TindakanModerasi::BANDING_DITOLAK,
    ];

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', TindakanModerasi::BANDING_MENUNGGU);
        $status = in_array($status, self::STATUS, true) ? $status : TindakanModerasi::BANDING_MENUNGGU;

        $banding = TindakanModerasi::with(['user', 'post', 'komentar', 'lampiran'])
            ->where('banding_status', $status)
            ->latest('banding_pada')
            ->paginate(20)
            ->withQueryString();

        return view('admin.banding', compact('banding', 'status'));
    }

    /**
     * Admin memutuskan banding. Jika diterima, postingan, balasan, atau akun dipulihkan.
     */
    public function putuskan(Request $request, int $id): RedirectResponse
    {
        $tindakan = TindakanModerasi::with('user')
            ->where('banding_status', TindakanModerasi::BANDING_MENUNGGU)
            ->findOrFail($id);

        $data = $request->validate([
            'keputusan' => ['required', Rule::in(['terima', 'tolak'])],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $diterima = $data['keputusan'] === 'terima';

        DB::transaction(function () use ($tindakan, $data, $diterima) {
            $perubahan = [
                'banding_status' => $diterima ? TindakanModerasi::BANDING_DITERIMA : TindakanModerasi::BANDING_DITOLAK,
                'status' => $diterima ? TindakanModerasi::STATUS_DIBATALKAN : TindakanModerasi::STATUS_BERLAKU,
                'diputuskan_pada' => now(),
                'catatan_admin' => $data['catatan_admin'] ?? null,
            ];

            if ($diterima) {
                $perubahan['hapus_pada'] = null;
            }

            $tindakan->forceFill($perubahan)->save();

            if ($diterima) {
                $this->pulihkan($tindakan);
            }

            $tujuan = match ($tindakan->jenis) {
                TindakanModerasi::JENIS_POSTINGAN => 'Postinganmu',
                TindakanModerasi::JENIS_KOMENTAR => 'Balasanmu',
                default => 'Akunmu',
            };

            $pesan = $diterima
                ? "Bandinganmu diterima. {$tujuan} dipulihkan."
                : 'Bandinganmu ditolak. Tindakan tetap berlaku.';

            if (! empty($data['catatan_admin'])) {
                $pesan .= " Catatan admin: {$data['catatan_admin']}";
            }

            Notifikasi::kirim(
                $tindakan->user,
                Notifikasi::TIPE_BANDING,
                $pesan,
                tindakanId: $tindakan->id,
            );
        });

        return back()->with('sukses', 'Keputusan banding disimpan dan pengguna sudah diberi tahu.');
    }

    public function unduhLampiran(int $id): Response
    {
        $lampiran = BandingLampiran::findOrFail($id);

        return Storage::disk('local')->download($lampiran->path, $lampiran->nama_asli);
    }

    private function pulihkan(TindakanModerasi $tindakan): void
    {
        if ($tindakan->jenis === TindakanModerasi::JENIS_POSTINGAN) {
            Post::withTrashed()->whereKey($tindakan->post_id)->first()?->restore();

            return;
        }

        if ($tindakan->jenis === TindakanModerasi::JENIS_KOMENTAR) {
            $komentar = KomentarPost::withTrashed()->whereKey($tindakan->komentar_id)->first();

            if ($komentar) {
                $komentar->restore();
                Post::whereKey($komentar->post_id)->increment('komentar');
            }

            return;
        }

        $tindakan->user->forceFill([
            'status_akun' => 'aktif',
            'alasan_tindakan' => null,
        ])->save();
    }
}