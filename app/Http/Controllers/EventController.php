<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        // Filter scope (Kota & Kampus) hanya untuk pengguna yang sudah login
        if (! auth()->check()) {
            $request->query->remove('scope');
        }

        $semua = DummyData::events();

        return view('event.index', [
            'events' => DummyData::filterEvents($semua, $request),
            'daftarKategori' => array_values(array_unique(array_column($semua, 'kategori'))),
        ]);
    }
    
    public function show(int $id)
    {
        $event = collect(DummyData::events())->firstWhere('id', $id);
        abort_if(! $event, 404);

        $datar = $this->komentarEventDatar($id);
        $komentar = $this->bangunPohonKomentar($datar);
        $jumlahKomentar = count($datar);

        return view('event.show', compact('event', 'komentar', 'jumlahKomentar'));
    }

    public function komentar(Request $request, int $id)
    {
        abort_if(! collect(DummyData::events())->firstWhere('id', $id), 404);

        $data = $request->validate([
            'isi' => 'nullable|string|max:500',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-matroska|max:51200',
            'lokasi' => 'nullable|string|max:500',
            'lokasi_nama' => 'nullable|string|max:255',
            'balas_ke' => 'nullable|string|max:40',
        ]);

        if (empty($data['isi']) && ! $request->hasFile('foto') && ! $request->hasFile('video') && empty($data['lokasi']) && empty($data['lokasi_nama'])) {
            return back()->withErrors(['isi' => 'Tulis komentar atau sertakan foto/video/lokasi.'])->withInput();
        }

        $balasKe = $data['balas_ke'] ?? null;
        if ($balasKe !== null && ! collect($this->komentarEventDatar($id))->firstWhere('uid', $balasKe)) {
            return back()->withErrors(['isi' => 'Komentar yang dibalas tidak ditemukan.'])->withInput();
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/komentar'), $nama);
            $fotoPath = '/uploads/komentar/'.$nama;
        }

        $videoPath = null;
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/komentar'), $nama);
            $videoPath = '/uploads/komentar/'.$nama;
        }

        $lokasiUrl = null;
        $lokasiNama = null;
        $lokasiRaw = ! empty($data['lokasi']) ? trim($data['lokasi']) : (! empty($data['lokasi_nama']) ? trim($data['lokasi_nama']) : null);
        if ($lokasiRaw) {
            if (str_starts_with($lokasiRaw, 'http://') || str_starts_with($lokasiRaw, 'https://')) {
                $lokasiUrl = $lokasiRaw;
            } else {
                $lokasiUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($lokasiRaw);
            }
            $lokasiNama = ! empty($data['lokasi_nama']) ? trim($data['lokasi_nama']) : $lokasiRaw;
        }

        $daftar = session("komentar_event.$id", []);
        $daftar[] = [
            'uid' => 's'.uniqid(),
            'induk' => $balasKe,
            'penulis' => auth()->check() ? auth()->user()->name : 'Anda',
            'isi' => $data['isi'] ?? '',
            'waktu' => 'baru saja',
            'foto' => $fotoPath,
            'video' => $videoPath,
            'lokasi' => $lokasiUrl,
            'lokasi_nama' => $lokasiNama,
        ];
        session(["komentar_event.$id" => $daftar]);

        $redirectParams = ['id' => $id];
        if ($request->filled('from')) {
            $redirectParams['from'] = $request->input('from');
        }

        $respon = redirect()->route('event.show', $redirectParams);
        if ($balasKe) {
            $respon = $respon->withFragment('komentar-'.$balasKe);
        }

        return $respon->with('sukses', 'Komentar berhasil dikirim.');
    }

    /**
     * Seluruh komentar event (data dasar + sesi) dalam bentuk datar, masing-masing punya uid dan induk.
     */
    private function komentarEventDatar(int $id): array
    {
        $daftar = [];

        foreach (DummyData::komentarEvent($id) as $i => $k) {
            $daftar[] = array_merge($k, ['uid' => 'd'.$i, 'induk' => null]);
        }

        foreach (session("komentar_event.$id", []) as $i => $k) {
            $daftar[] = array_merge(['uid' => 'l'.$i, 'induk' => null], $k);
        }

        return $daftar;
    }

    /**
     * Menyusun komentar datar menjadi pohon: setiap komentar membawa daftar balasannya.
     */
    private function bangunPohonKomentar(array $datar): array
    {
        $perInduk = [];
        foreach ($datar as $k) {
            $perInduk[$k['induk'] ?? ''][] = $k;
        }

        $bangun = function (?string $induk) use (&$bangun, $perInduk): array {
            return array_map(function (array $k) use ($bangun) {
                $k['balasan'] = $bangun($k['uid']);

                return $k;
            }, $perInduk[$induk ?? ''] ?? []);
        };

        return $bangun(null);
    }

    public function suka(int $id)
    {
        abort_if(! collect(DummyData::events())->firstWhere('id', $id), 404);

        $disukai = session('disukai_event', []);

        $disukai = in_array($id, $disukai, true)
            ? array_values(array_diff($disukai, [$id]))
            : array_merge($disukai, [$id]);

        session(['disukai_event' => $disukai]);

        return back();
    }

    public function edit(int $id)
    {
        $event = collect(DummyData::events())->firstWhere('id', $id);
        abort_if(! $event, 404);
        abort_if(($event['penulis'] ?? $event['penyelenggara']) !== auth()->user()->name && $event['penyelenggara'] !== auth()->user()->name, 403);

        $daftarKategori = array_values(array_unique(array_column(DummyData::events(), 'kategori')));

        return view('event.edit', [
            'event' => $event,
            'daftarKategori' => $daftarKategori,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $event = collect(DummyData::events())->firstWhere('id', $id);
        abort_if(! $event, 404);
        abort_if(($event['penulis'] ?? $event['penyelenggara']) !== auth()->user()->name && $event['penyelenggara'] !== auth()->user()->name, 403);

        $data = $request->validate([
            'judul' => 'required|string|max:150',
            'penyelenggara' => 'required|string|max:100',
            'scope' => 'required|in:Umum,Kampus',
            'kategori' => 'required|string|max:50',
            'tanggal' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal',
            'waktu' => 'required|string|max:100',
            'biaya' => 'required|string|max:50',
            'deskripsi' => 'required|string|max:1000',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-matroska|max:51200',
            'lokasi' => 'nullable|string|max:500',
            'lokasi_nama' => 'required_without:lokasi|string|max:255',
            'status' => 'nullable|in:Dibuka,Ditutup',
        ], [
            'lokasi_nama.required_without' => 'Lokasi acara wajib diisi.',
        ]);

        if (! DummyData::waktuTidakMundur($data['tanggal'], $data['tanggal_selesai'] ?? null, $data['waktu'])) {
            return back()->withErrors(['waktu' => 'Jam selesai harus setelah jam mulai.'])->withInput();
        }

        $fotoPath = $event['foto'] ?? null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $nama);
            $fotoPath = '/uploads/posts/'.$nama;
        }

        $videoPath = $event['video'] ?? null;
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $nama);
            $videoPath = '/uploads/posts/'.$nama;
        }

        $lokasiUrl = $event['lokasi_url'] ?? null;
        $lokasiNama = $event['lokasi'] ?? null;
        $lokasiRaw = ! empty($data['lokasi']) ? trim($data['lokasi']) : (! empty($data['lokasi_nama']) ? trim($data['lokasi_nama']) : null);
        if ($lokasiRaw) {
            if (str_starts_with($lokasiRaw, 'http://') || str_starts_with($lokasiRaw, 'https://')) {
                $lokasiUrl = $lokasiRaw;
            } else {
                $lokasiUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($lokasiRaw);
            }
            $lokasiNama = ! empty($data['lokasi_nama']) ? trim($data['lokasi_nama']) : $lokasiRaw;
        }

        $edits = session('events_edit', []);
        $edits[$id] = [
            'judul' => $data['judul'],
            'penyelenggara' => $data['penyelenggara'],
            'kategori' => $data['kategori'],
            'scope' => $data['scope'],
            'tanggal' => $data['tanggal'],
            'tanggal_selesai' => $data['tanggal_selesai'] ?? null,
            'status' => $data['status'] ?? 'Dibuka',
            'waktu' => $data['waktu'],
            'biaya' => $data['biaya'],
            'deskripsi' => $data['deskripsi'],
            'foto' => $fotoPath,
            'video' => $videoPath,
            'lokasi' => $lokasiNama,
            'lokasi_url' => $lokasiUrl,
        ];
        session(['events_edit' => $edits]);

        return redirect()->route('akun.index', ['tab' => 'postingan'])
            ->with('sukses', 'Event berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $event = collect(DummyData::events())->firstWhere('id', $id);
        abort_if(! $event, 404);
        abort_if(($event['penulis'] ?? $event['penyelenggara']) !== auth()->user()->name && $event['penyelenggara'] !== auth()->user()->name, 403);

        $dihapus = session('events_dihapus', []);
        $dihapus[] = $id;
        session(['events_dihapus' => array_values(array_unique($dihapus))]);

        return redirect()->route('akun.index', ['tab' => 'postingan'])
            ->with('sukses', 'Event berhasil dihapus.');
    }
}
