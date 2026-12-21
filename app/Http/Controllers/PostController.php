<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use App\Models\Event;
use App\Models\Post;
use App\Models\KomentarPost;
use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    protected const BATAS_KOMENTAR = 20;

    public function show(Request $request, int $id)
    {
        $post = DummyData::postById($id);
        abort_if(! $post, 404);

        $halaman = KomentarPost::halamanUntukPost(
            $id,
            self::BATAS_KOMENTAR,
            (int) $request->header('X-Komentar-Kursor', 0),
        );

        $adalahPertanyaan = ($post['jenis'] ?? Post::JENIS_DISKUSI) === Post::JENIS_PERTANYAAN;
        $jawabanTerbaikId = $adalahPertanyaan ? ($post['jawaban_terbaik_id'] ?? null) : null;
        $bisaTandai = $adalahPertanyaan && Auth::id() !== null && Auth::id() === ($post['user_id'] ?? null);

        if ($request->ajax()) {
            $respon = response()
                ->view('komponen.daftar-komentar', [
                    'komentar' => $halaman['items'],
                    'postId' => $id,
                    'jawabanTerbaikId' => $jawabanTerbaikId,
                    'bisaTandai' => $bisaTandai,
                ])
                ->header('X-Komentar-Habis', $halaman['kursor'] === null ? '1' : '0');

            if ($halaman['kursor'] !== null) {
                $respon->header('X-Komentar-Kursor', (string) $halaman['kursor']);
            }

            return $respon;
        }

        return view('post.show', [
            'post' => $post,
            'komentar' => $halaman['items'],
            'kursorKomentar' => $halaman['kursor'],
            'jawabanTerbaikId' => $jawabanTerbaikId,
            'jawabanTerbaik' => $jawabanTerbaikId ? KomentarPost::with('user')->find($jawabanTerbaikId) : null,
            'bisaTandai' => $bisaTandai,
        ]);
    }

    /**
     * Penanya menandai (atau melepas tanda) satu balasan sebagai jawaban terbantu.
     * Hanya ada satu jawaban terbantu per pertanyaan; menandai balasan lain memindahkan tandanya.
     */
    public function tandaiJawaban(Request $request, int $id, int $komentar): RedirectResponse
    {
        $post = Post::findOrFail($id);
        abort_if($post->user_id !== Auth::id(), 403);
        abort_unless($post->adalahPertanyaan(), 404);

        $item = KomentarPost::where('post_id', $post->id)->findOrFail($komentar);

        $hapusNotifikasi = fn (int $idKomentar) => Notifikasi::where('tipe', Notifikasi::TIPE_JAWABAN)
            ->where('post_id', $post->id)
            ->where('komentar_post_id', $idKomentar)
            ->delete();

        if ((int) $post->jawaban_terbaik_id === (int) $item->id) {
            $post->forceFill(['jawaban_terbaik_id' => null])->save();
            $hapusNotifikasi($item->id);
            $pesan = __('app.c_jawaban_dilepas');
        } else {
            if ($post->jawaban_terbaik_id) {
                $hapusNotifikasi((int) $post->jawaban_terbaik_id);
            }

            $post->forceFill(['jawaban_terbaik_id' => $item->id])->save();

            if ($item->user && $item->user_id !== Auth::id()) {
                Notifikasi::kirim(
                    $item->user,
                    Notifikasi::TIPE_JAWABAN,
                    Notifikasi::pesanJawabanTerbantu(Auth::user()->name),
                    postId: $post->id,
                    pelakuId: Auth::id(),
                    komentarId: $item->id,
                );
            }

            $pesan = __('app.c_jawaban_ditandai');
        }

        $parameter = ['id' => $post->id];
        if ($request->filled('from')) {
            $parameter['from'] = $request->input('from');
        }

        return redirect(route('post.show', $parameter).'#komentar-'.$item->id)->with('sukses', $pesan);
    }

    public function komentar(Request $request, int $id)
    {
        $post = Post::findOrFail($id);

        $data = $request->validate([
            'isi' => 'required|string|max:1000',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-matroska|max:51200',
            'lokasi' => 'nullable|string|max:500',
            'lokasi_nama' => 'nullable|string|max:255',
            'balas_ke' => 'nullable|integer',
        ], [
            'isi.required' => __('app.c_balasan_kosong'),
            'isi.max' => __('app.c_balasan_maks'),
        ]);

        $induk = null;
        if (isset($data['balas_ke'])) {
            $induk = KomentarPost::where('post_id', $post->id)->find($data['balas_ke']);
            if (! $induk) {
                return back()->withErrors(['isi' => __('app.c_balasan_dituju_tidak_ada')])->withInput();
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

        $komentarBaru = KomentarPost::create([
            'post_id' => $post->id,
            'induk_id' => $induk?->id,
            'user_id' => Auth::id(),
            'isi' => $data['isi'] ?? '',
            'foto' => $fotoPath,
            'video' => $videoPath,
            'lokasi' => $lokasiUrl,
            'lokasi_nama' => $lokasiNama,
        ]);

        $post->increment('komentar');

        if ($induk) {
            if ($induk->user && $induk->user_id !== Auth::id()) {
                Notifikasi::kirim(
                    $induk->user,
                    Notifikasi::TIPE_KOMENTAR,
                    Notifikasi::pesanKomentar(Auth::user()->name, true, $data['isi'] ?? null),
                    postId: $post->id,
                    pelakuId: Auth::id(),
                    komentarId: $komentarBaru->id,
                );
            }
        } elseif ($post->user && $post->user_id !== Auth::id()) {
            Notifikasi::kirim(
                $post->user,
                Notifikasi::TIPE_KOMENTAR,
                Notifikasi::pesanKomentar(Auth::user()->name, false, $data['isi'] ?? null),
                postId: $post->id,
                pelakuId: Auth::id(),
                komentarId: $komentarBaru->id,
            );
        }
        
        $redirectParams = ['id' => $id];
        if ($request->filled('from')) {
            $redirectParams['from'] = $request->input('from');
        }

        $respon = redirect()->route('post.show', $redirectParams);
        if ($induk) {
            $respon = $respon->withFragment('komentar-'.$induk->id);
        }

        return $respon->with('sukses', __('app.c_balasan_terkirim'));
    }

    public function create()
    {
        return view('post.create', [
            'daftarProdi' => DummyData::daftarProdi(),
            'daftarKategori' => array_values(array_unique(array_column(DummyData::events(), 'kategori'))),
            'daftarTopik' => DummyData::daftarTopik(),
        ]);
    }

    public function store(Request $request)
    {
        $tipe = $request->input('tipe', 'post');

        if ($tipe === 'event') {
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
                'lokasi_nama.required_without' => __('app.c_lokasi_wajib_peta'),
            ]);

            if (! DummyData::waktuTidakMundur($data['tanggal'], $data['tanggal_selesai'] ?? null, $data['waktu'])) {
                return back()->withErrors(['waktu' => __('app.c_jam_selesai_setelah_mulai')])->withInput();
            }

            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $file->move(public_path('uploads/posts'), $nama);
                $fotoPath = '/uploads/posts/'.$nama;
            }

            $videoPath = null;
            if ($request->hasFile('video')) {
                $file = $request->file('video');
                $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $file->move(public_path('uploads/posts'), $nama);
                $videoPath = '/uploads/posts/'.$nama;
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

            Event::create([
                'user_id' => Auth::id(),
                'penulis' => Auth::user()->name,
                'penyelenggara' => $data['penyelenggara'],
                'kampus' => Auth::user()->kampus,
                'kota' => Auth::user()->kota,
                'kategori' => $data['kategori'],
                'scope' => $data['scope'],
                'judul' => $data['judul'],
                'tanggal' => $data['tanggal'],
                'tanggal_selesai' => $data['tanggal_selesai'] ?? null,
                'waktu' => $data['waktu'],
                'lokasi' => $lokasiNama ?? 'Lokasi via Google Maps',
                'lokasi_url' => $lokasiUrl,
                'biaya' => $data['biaya'],
                'deskripsi' => $data['deskripsi'],
                'foto' => $fotoPath,
                'video' => $videoPath,
                'status' => $data['status'] ?? 'Dibuka',
            ]);

            return redirect()->route('akun.index', ['tab' => 'postingan'])->with('sukses', __('app.c_event_terpublikasi'));
        }

        // Postingan biasa
        $data = $request->validate([
            'scope' => 'required|in:Kota,Kampus',
            'jenis' => 'nullable|in:diskusi,pertanyaan',
            'topik' => ['nullable', 'string', Rule::in(DummyData::daftarTopik())],
            'konten' => 'required|string|min:20|max:500',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-matroska|max:51200',
            'lokasi' => 'nullable|string|max:500',
            'lokasi_nama' => 'nullable|string|max:255',
        ], [
            'scope.required' => __('app.c_pilih_forum_tujuan'),
            'scope.in' => __('app.c_pilih_forum_tersedia'),
            'konten.required' => __('app.c_isi_topik_kosong'),
            'konten.min' => __('app.c_isi_topik_min'),
            'konten.max' => __('app.c_isi_topik_maks'),
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $nama);
            $fotoPath = '/uploads/posts/'.$nama;
        }

        $videoPath = null;
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $nama);
            $videoPath = '/uploads/posts/'.$nama;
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

        $baru = session('postingan_baru', []);

        Post::create([
            'user_id' => Auth::id(),
            'penulis' => Auth::user()->name,
            'kampus' => Auth::user()->kampus,
            'kota' => Auth::user()->kota,
            'prodi' => Auth::user()->prodi,
            'scope' => $data['scope'],
            'jenis' => $data['jenis'] ?? Post::JENIS_DISKUSI,
            'topik' => $data['topik'] ?? null,
            'konten' => $data['konten'],
            'foto' => $fotoPath,
            'video' => $videoPath,
            'lokasi' => $lokasiUrl,
            'lokasi_nama' => $lokasiNama,
        ]);

        return redirect()->route('akun.index', ['tab' => 'postingan'])
            ->with('sukses', __('app.c_postingan_terbit'));
    }

    public function suka(int $id)
    {
        $post = Post::findOrFail($id);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $perubahan = $user->postsDisukai()->toggle($post->id);

        if (count($perubahan['attached']) > 0) {
            $post->increment('suka');

            if ($post->user_id && $post->user_id !== $user->id) {
                Notifikasi::kirim(
                    $post->user,
                    Notifikasi::TIPE_SUKA,
                    "{$user->name} menyukai postinganmu.",
                    postId: $post->id,
                    pelakuId: $user->id,
                );
            }
        } 
        
        elseif ($post->suka > 0) {
            $post->decrement('suka');

            Notifikasi::where('user_id', $post->user_id)
                ->where('tipe', Notifikasi::TIPE_SUKA)
                ->where('post_id', $post->id)
                ->where('pelaku_id', $user->id)
                ->delete();
        }

        return back();
    }    
        
    /**
     * Menyimpan atau membatalkan simpanan postingan. Simpanan bersifat pribadi dan tidak terlihat orang lain.
     */
    public function simpan(int $id)
    {
        $post = Post::findOrFail($id);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $perubahan = $user->postsDisimpan()->toggle($post->id);

        $pesan = count($perubahan['attached']) > 0
            ? __('app.c_postingan_disimpan')
            : __('app.c_postingan_dihapus_simpan');

        return back()->with('sukses', $pesan);
    }

    public function edit(int $id)
    {
        $post = Post::findOrFail($id);
        abort_if($post->user_id !== Auth::id(), 403);

        return view('post.edit', [
            'post' => $post,
            'daftarProdi' => DummyData::daftarProdi(),
            'daftarTopik' => DummyData::daftarTopik(),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $post = Post::findOrFail($id);
        abort_if($post->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'scope' => 'required|in:Kota,Kampus',
            'jenis' => 'nullable|in:diskusi,pertanyaan',
            'topik' => ['nullable', 'string', Rule::in(DummyData::daftarTopik())],
            'konten' => 'required|string|min:20|max:500',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-matroska|max:51200',
            'lokasi' => 'nullable|string|max:500',
            'lokasi_nama' => 'nullable|string|max:255',
        ], [
            'scope.required' => __('app.c_pilih_forum_tujuan'),
            'scope.in' => __('app.c_pilih_forum_tersedia'),
            'konten.required' => __('app.c_isi_topik_kosong'),
            'konten.min' => __('app.c_isi_topik_min'),
            'konten.max' => __('app.c_isi_topik_maks'),
        ]);

        $fotoPath = $post->foto;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $nama);
            $fotoPath = '/uploads/posts/'.$nama;
        }

        $videoPath = $post->video;
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $nama = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $nama);
            $videoPath = '/uploads/posts/'.$nama;
        }

        $lokasiUrl = $post->lokasi;
        $lokasiNama = $post->lokasi_nama;
        $lokasiRaw = ! empty($data['lokasi']) ? trim($data['lokasi']) : (! empty($data['lokasi_nama']) ? trim($data['lokasi_nama']) : null);
        if ($lokasiRaw) {
            if (str_starts_with($lokasiRaw, 'http://') || str_starts_with($lokasiRaw, 'https://')) {
                $lokasiUrl = $lokasiRaw;
            } else {
                $lokasiUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($lokasiRaw);
            }
            $lokasiNama = ! empty($data['lokasi_nama']) ? trim($data['lokasi_nama']) : $lokasiRaw;
        }

        $post->update([
            'kampus' => Auth::user()->kampus,
            'kota' => Auth::user()->kota,
            'prodi' => Auth::user()->prodi,
            'scope' => $data['scope'],
            'jenis' => $data['jenis'] ?? $post->jenis,
            'topik' => $data['topik'] ?? null,
            'konten' => $data['konten'],
            'foto' => $fotoPath,
            'video' => $videoPath,
            'lokasi' => $lokasiUrl,
            'lokasi_nama' => $lokasiNama,
        ]);

        // Postingan yang tidak lagi berupa pertanyaan tidak boleh menyimpan jawaban terbantu
        if (! $post->adalahPertanyaan() && $post->jawaban_terbaik_id !== null) {
            Notifikasi::where('tipe', Notifikasi::TIPE_JAWABAN)->where('post_id', $post->id)->delete();
            $post->forceFill(['jawaban_terbaik_id' => null])->save();
        }

        return redirect()->route('akun.index', ['tab' => 'postingan'])
            ->with('sukses', __('app.c_postingan_diperbarui'));
    }}
