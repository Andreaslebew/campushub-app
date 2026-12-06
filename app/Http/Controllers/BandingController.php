<?php

namespace App\Http\Controllers;

use App\Models\TindakanModerasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BandingController extends Controller
{
    public function show(int $id): View
    {
        $tindakan = $this->tindakanMilikSaya($id);

        return view('banding.show', compact('tindakan'));
    }

    public function store(Request $request, int $id): RedirectResponse
    {
        $tindakan = $this->tindakanMilikSaya($id);

        if (! $tindakan->bisaBanding()) {
            return back()->withErrors(['isi_banding' => 'Tindakan ini tidak bisa dibanding lagi.']);
        }

        $data = $request->validate([
            'isi_banding' => ['required', 'string', 'min:20', 'max:1000'],
        ], [
            'isi_banding.required' => 'Jelaskan alasan bandingmu terlebih dahulu.',
            'isi_banding.min' => 'Penjelasan banding minimal 20 karakter.',
            'isi_banding.max' => 'Penjelasan banding maksimal 1000 karakter.',
        ]);

        $tindakan->forceFill([
            'banding_isi' => $data['isi_banding'],
            'banding_status' => TindakanModerasi::BANDING_MENUNGGU,
            'banding_pada' => now(),
        ])->save();

        return back()->with('sukses', 'Bandingmu sudah dikirim. Admin akan meninjaunya.');
    }

    private function tindakanMilikSaya(int $id): TindakanModerasi
    {
        return TindakanModerasi::with('post')
            ->where('user_id', auth()->id())
            ->findOrFail($id);
    }
}