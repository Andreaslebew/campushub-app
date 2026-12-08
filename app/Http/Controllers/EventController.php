<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KomentarEvent;
use App\Support\DummyData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $komentar = KomentarEvent::pohonUntukEvent($id);
        $jumlahKomentar = $event['komentar'];

        return view('event.show', compact('event', 'komentar', 'jumlahKomentar'));
    }

    public function komentar(Request $request, int $id)
    {
        $event = Event::findOrFail($id);

        $data = $request->validate([
            'isi' => 'nullable|string|max:500',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-matroska|max:51200',
            'lokasi' => 'nullable|string|max:500',
            'lokasi_nama' => 'nullable|string|max:255',
            'balas_ke' => ['nullable', 'regex:/^e\d+$/'],
        ]);

        if (empty($data['isi']) && ! $request->hasFile('foto') && ! $request->hasFile('video') && empty($data['lokasi']) && empty($data['lokasi_nama'])) {
            return back()->withErrors(['isi' => 'Tulis komentar atau sertakan foto/video/lokasi.'])->withInput();
        }

        $induk = null;
        if (! empty($data['balas_ke'])) {
            $induk = KomentarEvent::where('event_id', $event->id)->find((int) substr($data['balas_ke'], 1));
            if (! $induk) {
                return back()->withErrors(['isi' => 'Komentar yang dibalas tidak ditemukan.'])->withInput();
            }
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

        $komentar = KomentarEvent::create([
            'event_id' => $event->id,
            'induk_id' => $induk?->id,
            'user_id' => Auth::id(),
            'isi' => $data['isi'] ?? null,
            'foto' => $fotoPath,
            'video' => $videoPath,
            'lokasi' => $lokasiUrl,
            'lokasi_nama' => $lokasiNama,
        ]);

        $event->increment('komentar');

        $redirectParams = ['id' => $id];
        if ($request->filled('from')) {
            $redirectParams['from'] = $request->input('from');
        }

        $respon = redirect()->route('event.show', $redirectParams);
        if ($induk) {
            $respon = $respon->withFragment('komentar-e'.$induk->id);
        }

        return $respon->with('sukses', 'Komentar berhasil dikirim.');
    }

    public function suka(int $id)
    {
        $event = Event::findOrFail($id);

        $perubahan = Auth::user()->eventDisukai()->toggle($event->id);

        if (count($perubahan['attached']) > 0) {
            $event->increment('suka');
        } elseif ($event->suka > 0) {
            $event->decrement('suka');
        }

        return back();
    }

    public function edit(int $id)
    {
        $event = collect(DummyData::events())->firstWhere('id', $id);
        abort_if(! $event, 404);
        abort_if($event['user_id'] !== auth()->id(), 403);

        $daftarKategori = array_values(array_unique(array_column(DummyData::events(), 'kategori')));

        return view('event.edit', [
            'event' => $event,
            'daftarKategori' => $daftarKategori,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $event = Event::findOrFail($id);
        abort_if($event->user_id !== auth()->id(), 403);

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

        $fotoPath = $event->foto;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $nama);
            $fotoPath = '/uploads/posts/'.$nama;
        }

        $videoPath = $event->video;
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $nama);
            $videoPath = '/uploads/posts/'.$nama;
        }

        $lokasiUrl = $event->lokasi_url;
        $lokasiNama = $event->lokasi;
        $lokasiRaw = ! empty($data['lokasi']) ? trim($data['lokasi']) : (! empty($data['lokasi_nama']) ? trim($data['lokasi_nama']) : null);
        if ($lokasiRaw) {
            if (str_starts_with($lokasiRaw, 'http://') || str_starts_with($lokasiRaw, 'https://')) {
                $lokasiUrl = $lokasiRaw;
            } else {
                $lokasiUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($lokasiRaw);
            }
            $lokasiNama = ! empty($data['lokasi_nama']) ? trim($data['lokasi_nama']) : $lokasiRaw;
        }

        $event->update([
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
        ]);

        return redirect()->route('akun.index', ['tab' => 'postingan'])
            ->with('sukses', 'Event berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $event = Event::findOrFail($id);
        abort_if($event->user_id !== auth()->id(), 403);

        // Suka dan komentar event ikut terhapus lewat foreign key
        $event->delete();

        return redirect()->route('akun.index', ['tab' => 'postingan'])
            ->with('sukses', 'Event berhasil dihapus.');
    }
}
