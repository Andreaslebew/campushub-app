<?php

namespace App\Http\Controllers;

use App\Models\BandingLampiran;
use App\Models\TindakanModerasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            return back()->withErrors(['isi_banding' => 'Banding tidak bisa diajukan untuk tindakan ini.']);
        }

        $data = $request->validate([
            'isi_banding' => ['required', 'string', 'min:20', 'max:1000'],
            'lampiran' => ['nullable', 'array', 'max:5'],
            'lampiran.*' => ['file', 'max:20480'],
        ], [
            'isi_banding.required' => 'Jelaskan alasan bandingmu terlebih dahulu.',
            'isi_banding.min' => 'Penjelasan banding minimal 20 karakter.',
            'isi_banding.max' => 'Penjelasan banding maksimal 1000 karakter.',
            'lampiran.max' => 'Maksimal 5 file lampiran.',
            'lampiran.*.file' => 'Lampiran harus berupa file.',
            'lampiran.*.max' => 'Ukuran setiap file maksimal 20 MB.',
        ]);

        DB::transaction(function () use ($request, $tindakan, $data) {
            $tindakan->forceFill([
                'banding_isi' => $data['isi_banding'],
                'banding_status' => TindakanModerasi::BANDING_MENUNGGU,
                'banding_pada' => now(),
            ])->save();

            foreach ($request->file('lampiran', []) as $file) {
                BandingLampiran::create([
                    'tindakan_moderasi_id' => $tindakan->id,
                    'nama_asli' => $file->getClientOriginalName(),
                    'path' => $file->store('banding', 'local'),
                    'ukuran' => $file->getSize(),
                ]);
            }
        });

        return back()->with('sukses', 'Bandingmu sudah dikirim. Admin akan meninjaunya.');
    }

    private function tindakanMilikSaya(int $id): TindakanModerasi
    {
        return TindakanModerasi::with(['post', 'lampiran'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);
    }
}