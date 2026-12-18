<?php

namespace App\Http\Controllers;

use App\Models\LaporanAkun;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LaporanAkunController extends Controller
{
    public function store(Request $request, int $id): RedirectResponse
    {
        $terlapor = User::findOrFail($id);

        abort_if($terlapor->id === Auth::id(), 403, __('app.c_lapor_akun_sendiri'));
        abort_if($terlapor->isAdmin(), 403, __('app.c_lapor_akun_admin'));

        $data = $request->validate([
            'alasan' => ['required', Rule::in(LaporanAkun::ALASAN)],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        LaporanAkun::firstOrCreate(
            ['terlapor_id' => $terlapor->id, 'pelapor_id' => Auth::id()],
            ['alasan' => $data['alasan'], 'keterangan' => $data['keterangan'] ?? null]
        );

        return back()->with('sukses', __('app.c_laporan_akun_diterima'));
    }
}
