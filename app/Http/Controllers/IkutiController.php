<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class IkutiController extends Controller
{
    /**
     * Mengikuti atau berhenti mengikuti seorang pengguna. Pengguna yang baru diikuti akan diberi tahu,
     * dan notifikasinya dihapus jika pengikut berhenti mengikuti.
     */
    public function toggle(int $id): RedirectResponse
    {
        $target = User::findOrFail($id);

        /** @var User $user */
        $user = Auth::user();

        abort_if($target->id === $user->id, 403);

        $perubahan = $user->mengikuti()->toggle($target->id);

        if (count($perubahan['attached']) > 0) {
            Notifikasi::kirim(
                $target,
                Notifikasi::TIPE_IKUTI,
                Notifikasi::pesanIkuti($user->name),
                pelakuId: $user->id,
            );

            return back()->with('sukses', __('app.c_mulai_ikuti', ['nama' => $target->name]));
        }

        Notifikasi::where('user_id', $target->id)
            ->where('tipe', Notifikasi::TIPE_IKUTI)
            ->where('pelaku_id', $user->id)
            ->delete();

        return back()->with('sukses', __('app.c_berhenti_ikuti', ['nama' => $target->name]));
    }
}
