<?php

namespace App\Http\Controllers;

use App\Models\Kampus;
use App\Models\Kota;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminWilayahController extends Controller
{
    /**
     * Pesan validasi nama wilayah. Dibuat sebagai method (bukan konstanta)
     * karena __() hanya bisa dipanggil saat runtime.
     *
     * @return array<string, string>
     */
    private function pesanValidasi(): array
    {
        return [
            'nama.required' => __('app.c_nama_wajib'),
            'nama.unique' => __('app.c_nama_sudah_ada'),
            'nama.max' => __('app.c_nama_terlalu_panjang'),
        ];
    }

    public function index(): View
    {
        [$perKota, $perKampus] = $this->hitungPengguna();
        $daftarKota = Kota::with('kampus')->orderBy('nama')->get();

        return view('admin.wilayah', compact('daftarKota', 'perKota', 'perKampus'));
    }

    public function statistik(): View
    {
        [$perKota, $perKampus] = $this->hitungPengguna();

        $statKota = Kota::all()
            ->map(fn (Kota $kota) => ['nama' => $kota->nama, 'total' => $perKota[$kota->nama] ?? 0])
            ->sortByDesc('total')
            ->values();

        $statKampus = Kampus::with('kota')->get()
            ->map(fn (Kampus $kampus) => [
                'nama' => $kampus->nama,
                'kota' => $kampus->kota->nama,
                'total' => $perKampus[$kampus->kota->nama.'|'.$kampus->nama] ?? 0,
            ])
            ->sortByDesc('total')
            ->values();

        $total = $perKota->sum();

        return view('admin.statistik', compact('total', 'statKota', 'statKampus'));
    }

    public function simpanKota(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kota,nama'],
        ], $this->pesanValidasi());

        Kota::create(['nama' => $data['nama']]);

        return back()->with('sukses', __('app.c_kota_ditambahkan'));
    }

    public function ubahKota(Request $request, int $id): RedirectResponse
    {
        $kota = Kota::findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kota', 'nama')->ignore($kota->id)],
        ], $this->pesanValidasi());

        $lama = $kota->nama;

        DB::transaction(function () use ($kota, $lama, $data) {
            $kota->update(['nama' => $data['nama']]);
            User::where('kota', $lama)->update(['kota' => $data['nama']]);
            Post::where('kota', $lama)->update(['kota' => $data['nama']]);
        });

        return back()->with('sukses', __('app.c_nama_kota_diperbarui'));
    }

    public function hapusKota(int $id): RedirectResponse
    {
        $kota = Kota::withCount('kampus')->findOrFail($id);

        if ($kota->kampus_count > 0) {
            return back()->withErrors(['kota' => "Kota {$kota->nama} masih punya {$kota->kampus_count} kampus. Hapus kampusnya dulu."]);
        }

        if (User::where('kota', $kota->nama)->exists()) {
            return back()->withErrors(['kota' => "Kota {$kota->nama} masih dipakai pengguna, jadi tidak bisa dihapus. Ubah namanya saja jika perlu."]);
        }

        $kota->delete();

        return back()->with('sukses', __('app.c_kota_dihapus'));
    }

    public function simpanKampus(Request $request, int $id): RedirectResponse
    {
        $kota = Kota::findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('kampus', 'nama')->where('kota_id', $kota->id)],
        ], $this->pesanValidasi());

        $kota->kampus()->create(['nama' => $data['nama']]);

        return back()->with('sukses', __('app.c_kampus_ditambahkan'));
    }

    public function ubahKampus(Request $request, int $id): RedirectResponse
    {
        $kampus = Kampus::with('kota')->findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('kampus', 'nama')->where('kota_id', $kampus->kota_id)->ignore($kampus->id)],
        ], $this->pesanValidasi());

        $lama = $kampus->nama;
        $namaKota = $kampus->kota->nama;

        DB::transaction(function () use ($kampus, $lama, $namaKota, $data) {
            $kampus->update(['nama' => $data['nama']]);
            User::where('kota', $namaKota)->where('kampus', $lama)->update(['kampus' => $data['nama']]);
            Post::where('kota', $namaKota)->where('kampus', $lama)->update(['kampus' => $data['nama']]);
        });

        return back()->with('sukses', __('app.c_nama_kampus_diperbarui'));
    }

    public function hapusKampus(int $id): RedirectResponse
    {
        $kampus = Kampus::with('kota')->findOrFail($id);

        if (User::where('kota', $kampus->kota->nama)->where('kampus', $kampus->nama)->exists()) {
            return back()->withErrors(['kampus' => "{$kampus->nama} masih dipakai pengguna, jadi tidak bisa dihapus. Ubah namanya saja jika perlu."]);
        }

        $kampus->delete();

        return back()->with('sukses', __('app.c_kampus_dihapus'));
    }

    /**
     * @return array{0: \Illuminate\Support\Collection, 1: \Illuminate\Support\Collection}
     */
    private function hitungPengguna(): array
    {
        $perKota = User::where('role', '!=', 'admin')->whereNotNull('kota')
            ->selectRaw('kota, count(*) as total')
            ->groupBy('kota')
            ->pluck('total', 'kota');

        $perKampus = User::where('role', '!=', 'admin')->whereNotNull('kampus')
            ->selectRaw('kota, kampus, count(*) as total')
            ->groupBy('kota', 'kampus')
            ->get()
            ->mapWithKeys(fn ($baris) => [$baris->kota.'|'.$baris->kampus => $baris->total]);

        return [$perKota, $perKampus];
    }
}