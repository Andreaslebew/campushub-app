<?php

namespace App\Http\Controllers;

use App\Models\KomentarPost;
use App\Models\LaporanAkun;
use App\Models\LaporanPost;
use App\Models\Notifikasi;
use App\Models\Post;
use App\Models\TindakanModerasi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'jumlahPengguna' => User::count(),
            'jumlahPostingan' => Post::count(),
            'laporanMenunggu' => LaporanPost::where('status', LaporanPost::STATUS_MENUNGGU)->count(),
            'bandingMenunggu' => \App\Models\TindakanModerasi::where('banding_status', \App\Models\TindakanModerasi::BANDING_MENUNGGU)->count(),
            'laporanTerbaru' => LaporanPost::with(['post', 'pelapor'])
                ->where('status', LaporanPost::STATUS_MENUNGGU)
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function postingan(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $posts = Post::query()
            ->withCount('laporan')
            ->when($q !== '', fn ($query) => $query
                ->where('konten', 'like', "%{$q}%")
                ->orWhere('penulis', 'like', "%{$q}%"))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.postingan', compact('posts', 'q'));
    }

    /**
     * Menghapus postingan sementara (bisa dipulihkan jika banding diterima).
     * Pengguna langsung diberi notifikasi berisi alasan.
     */
    public function hapusPostingan(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'max:500'],
        ], [
            'alasan.required' => __('app.c_alasan_hapus_wajib'),
        ]);

        $post = Post::findOrFail($id);

        DB::transaction(function () use ($post, $data) {
            $post->delete();

            if (! $post->user_id) {
                return;
            }

            $tindakan = TindakanModerasi::create([
                'user_id' => $post->user_id,
                'post_id' => $post->id,
                'jenis' => TindakanModerasi::JENIS_POSTINGAN,
                'alasan' => $data['alasan'],
            ]);

            Notifikasi::kirim(
                $post->user,
                Notifikasi::TIPE_PERINGATAN,
                "Postinganmu dihapus oleh admin. Alasan: {$data['alasan']}",
                tindakanId: $tindakan->id,
            );
        });

        return redirect()->route('admin.postingan')
            ->with('sukses', __('app.c_postingan_dihapus_banding'));
    }

    /**
     * Menghapus balasan sementara (bisa dipulihkan jika banding diterima).
     */
    public function hapusKomentar(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'max:500'],
        ], [
            'alasan.required' => __('app.c_alasan_hapus_wajib'),
        ]);

        $komentar = KomentarPost::with('post')->findOrFail($id);

        DB::transaction(function () use ($komentar, $data) {
            $jumlah = 1 + $komentar->keturunan()->whereNull('deleted_at')->count();
            $komentar->delete();
            $komentar->post?->decrement('komentar', $jumlah);

            if (! $komentar->user_id) {
                return;
            }

            $tindakan = TindakanModerasi::create([
                'user_id' => $komentar->user_id,
                'post_id' => $komentar->post_id,
                'komentar_id' => $komentar->id,
                'jenis' => TindakanModerasi::JENIS_KOMENTAR,
                'alasan' => $data['alasan'],
            ]);

            Notifikasi::kirim(
                $komentar->user,
                Notifikasi::TIPE_PERINGATAN,
                "Balasanmu dihapus oleh admin. Alasan: {$data['alasan']}",
                postId: $komentar->post_id,
                tindakanId: $tindakan->id,
            );
        });

        return back()->with('sukses', __('app.c_balasan_dihapus_banding'));
    }

    public function laporan(Request $request): View
    {
        $jenis = $request->query('jenis') === 'akun' ? 'akun' : 'postingan';
        $status = $request->query('status', LaporanPost::STATUS_MENUNGGU);
        $statusValid = $jenis === 'akun' ? LaporanAkun::STATUS : LaporanPost::STATUS;
        $status = in_array($status, $statusValid, true) ? $status : LaporanPost::STATUS_MENUNGGU;

        if ($jenis === 'akun') {
            $laporan = LaporanAkun::with(['terlapor', 'pelapor'])
                ->where('status', $status)
                ->latest()
                ->paginate(20)
                ->withQueryString();

            $ringkasan = LaporanAkun::query()
                ->selectRaw('status, count(*) as jumlah')
                ->groupBy('status')
                ->pluck('jumlah', 'status');
        } else {
            $laporan = LaporanPost::with(['post', 'pelapor'])
                ->where('status', $status)
                ->latest()
                ->paginate(20)
                ->withQueryString();

            $ringkasan = LaporanPost::query()
                ->selectRaw('status, count(*) as jumlah')
                ->groupBy('status')
                ->pluck('jumlah', 'status');
        }

        return view('admin.laporan', compact('laporan', 'status', 'ringkasan', 'jenis'));
    }

    public function perbaruiLaporan(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(LaporanPost::STATUS)],
        ]);

        LaporanPost::findOrFail($id)->update(['status' => $data['status']]);

        return back()->with('sukses', __('app.c_status_laporan_diperbarui'));
    }

    public function perbaruiLaporanAkun(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(LaporanAkun::STATUS)],
        ]);

        LaporanAkun::findOrFail($id)->update(['status' => $data['status']]);

        return back()->with('sukses', __('app.c_status_laporan_diperbarui'));
    }
}
