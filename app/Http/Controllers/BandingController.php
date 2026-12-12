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
            return back()->withErrors(['isi_banding' => __('app.c_banding_tidak_bisa')]);
        }

        $data = $request->validate([
            'isi_banding' => ['required', 'string', 'min:20', 'max:1000'],
            'lampiran' => ['nullable', 'array', 'max:5'],
            'lampiran.*' => ['file', 'max:20480'],
        ], [
            'isi_banding.required' => __('app.c_banding_wajib_jelas'),
            'isi_banding.min' => __('app.c_banding_min'),
            'isi_banding.max' => __('app.c_banding_maks'),
            'lampiran.max' => __('app.c_lampiran_maks'),
            'lampiran.*.file' => __('app.c_lampiran_harus_file'),
            'lampiran.*.max' => __('app.c_ukuran_file_maks'),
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

        return back()->with('sukses', __('app.c_banding_terkirim'));
    }

    private function tindakanMilikSaya(int $id): TindakanModerasi
    {
        return TindakanModerasi::with(['post', 'lampiran'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);
    }
}