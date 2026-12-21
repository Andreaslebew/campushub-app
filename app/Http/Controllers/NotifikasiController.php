<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = auth()->user()->notifikasiUntukDitampilkan()
            ->with(['pelaku', 'komentar'])
            ->latest('id')
            ->take(100)
            ->get()
            ->map(fn (Notifikasi $item) => $this->keArray($item))
            ->all();

        return view('notifikasi', compact('notifikasi'));
    }

    /**
     * Dipanggil berkala oleh browser untuk notifikasi real-time tanpa refresh halaman.
     */
    public function terbaru(Request $request): JsonResponse
    {
        $user = $request->user();
        $sejak = (int) $request->query('sejak', 0);

        $baru = $user->notifikasiUntukDitampilkan()
            ->with(['pelaku', 'komentar'])
            ->where('id', '>', $sejak)
            ->oldest('id')
            ->get()
            ->map(fn (Notifikasi $item) => $this->keArray($item))
            ->values();

        return response()->json([
            'jumlah_belum_dibaca' => $user->jumlahNotifikasiBelumDibaca(),
            'jumlah_perlu_tinjau' => $user->jumlahPerluTinjau(),
            'id_terakhir' => (int) $user->notifikasiUntukDitampilkan()->max('id'),
            'baru' => $baru,
        ]);
    }

    public function baca(int $id)
    {
        $notif = auth()->user()->notifikasi()->findOrFail($id);

        if (! $notif->dibaca_pada) {
            $notif->forceFill(['dibaca_pada' => now()])->save();
        }

        if ($notif->tindakan_moderasi_id) {
            return redirect()->route('banding.show', $notif->tindakan_moderasi_id);
        }

        if ($notif->tipe === Notifikasi::TIPE_IKUTI && $notif->pelaku_id) {
            return redirect()->route('pengguna.show', $notif->pelaku_id);
        }

        if ($notif->post_id) {
            $tujuan = route('post.show', [
                'id' => $notif->post_id,
                'from' => route('notifikasi').'#notif-'.$notif->id,
            ]);

            if ($notif->tipe === Notifikasi::TIPE_JAWABAN && $notif->komentar_post_id) {
                $tujuan .= '#komentar-'.$notif->komentar_post_id;
            }

            return redirect($tujuan);
        }

        return redirect()->route('notifikasi');
    }

    private function keArray(Notifikasi $item): array
    {
        return [
            'id' => $item->id,
            'tipe' => $item->tipe,
            'pesan' => $item->pesanTerkini(),
            'waktu' => $item->created_at->diffForHumans(),
            'dibaca' => $item->dibaca_pada !== null,
            'post_id' => $item->post_id,
        ];
    }
}