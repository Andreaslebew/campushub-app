<?php

namespace App\Http\Controllers;

use App\Models\KomentarPost;
use App\Models\Notifikasi;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class KelolaKontenController extends Controller
{
    /**
     * Pemilik menghapus postingannya sendiri secara permanen beserta balasan dan lampirannya.
     */
    public function hapusPostingan(int $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        abort_if($post->user_id !== Auth::id(), 403);

        KomentarPost::where('post_id', $post->id)->get()->each(function (KomentarPost $komentar) {
            $this->hapusFile($komentar->foto);
            $this->hapusFile($komentar->video);
        });

        $this->hapusFile($post->foto);
        $this->hapusFile($post->video);

        Notifikasi::whereIn('komentar_post_id', KomentarPost::where('post_id', $post->id)->pluck('id'))->delete();
        $post->forceDelete();

        return redirect()->route('akun.index', ['tab' => 'postingan'])
            ->with('sukses', 'Postingan berhasil dihapus.');
    }

    public function updateKomentar(Request $request, int $id, int $komentar): RedirectResponse
    {
        $item = KomentarPost::where('post_id', $id)->findOrFail($komentar);
        abort_if($item->user_id !== Auth::id(), 403);

        $data = $request->validateWithBag('edit_'.$komentar, [
            'isi' => ['required', 'string', 'max:1000'],
        ], [
            'isi.required' => 'Balasan tidak boleh kosong.',
            'isi.max' => 'Balasan maksimal 1000 karakter.',
        ]);

        $item->forceFill([
            'isi' => $data['isi'],
            'diedit_pada' => now(),
        ])->save();

        return redirect(route('post.show', $id).'#komentar-'.$komentar)
            ->with('sukses', 'Balasan berhasil diperbarui.');
    }

    /**
     * Pemilik menghapus balasannya sendiri secara permanen.
     */
    public function hapusKomentar(int $id, int $komentar): RedirectResponse
    {
        $item = KomentarPost::where('post_id', $id)->findOrFail($komentar);
        abort_if($item->user_id !== Auth::id(), 403);

        $turunan = $item->keturunan();
        $this->hapusFile($item->foto);
        $this->hapusFile($item->video);
        foreach ($turunan as $anak) {
            $this->hapusFile($anak->foto);
            $this->hapusFile($anak->video);
        }

        $jumlah = 1 + $turunan->whereNull('deleted_at')->count();
        $item->forceDelete();
        Post::whereKey($id)->decrement('komentar', $jumlah);

        return back()->with('sukses', 'Balasan berhasil dihapus.');
    }

    private function hapusFile(?string $path): void
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}