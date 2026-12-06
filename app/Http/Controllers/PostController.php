<?php

namespace App\Http\Controllers;

use App\Support\DummyData;
use App\Models\Post;
use App\Models\KomentarPost;
use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function show(int $id)
    {
        $post = collect(DummyData::posts())->firstWhere('id', $id);
        abort_if(! $post, 404);

        $komentar = KomentarPost::with('user')
            ->where('post_id', $id)
            ->oldest()
            ->get()
            ->map(fn (KomentarPost $item) => $item->keArray())
            ->all();

        return view('post.show', compact('post', 'komentar'));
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
        ], [
            'isi.required' => 'Balasan tidak boleh kosong.',
            'isi.max' => 'Balasan maksimal 1000 karakter.',
        ]);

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

        KomentarPost::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'isi' => $data['isi'] ?? '',
            'foto' => $fotoPath,
            'video' => $videoPath,
            'lokasi' => $lokasiUrl,
            'lokasi_nama' => $lokasiNama,
        ]);

        $post->increment('komentar');

        if ($post->user && $post->user_id !== Auth::id()) {
            Notifikasi::kirim(
                $post->user,
                Notifikasi::TIPE_KOMENTAR,
                Auth::user()->name.' membalas postinganmu: '.Str::limit($data['isi'] ?? 'mengirim lampiran', 80),
                postId: $post->id,
                pelakuId: Auth::id(),
            );
        }
        
        $redirectParams = ['id' => $id];
        if ($request->filled('from')) {
            $redirectParams['from'] = $request->input('from');
        }

        return redirect()->route('post.show', $redirectParams)->with('sukses', 'Balasan berhasil dikirim.');
    }

    public function create()
    {
        return view('post.create', [
            'daftarProdi' => DummyData::daftarProdi(),
            'daftarKategori' => array_values(array_unique(array_column(DummyData::events(), 'kategori'))),
        ]);
    }

    public function store(Request $request)
    {
        $tipe = $request->input('tipe', 'post');

        if ($tipe === 'event') {
            $data = $request->validate([
                'judul' => 'required|string|max:150',
                'penyelenggara' => 'required|string|max:100',
                'scope' => 'required|in:Kota,Kampus',
                'kategori' => 'required|string|max:50',
                'tanggal' => 'required|date',
                'waktu' => 'required|string|max:100',
                'biaya' => 'required|string|max:50',
                'deskripsi' => 'required|string|max:1000',
                'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
                'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-matroska|max:51200',
                'lokasi' => 'nullable|string|max:500',
                'lokasi_nama' => 'nullable|string|max:255',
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

            $baruEvent = session('events_baru', []);
            $baruEvent[] = [
                'id' => 5000 + count($baruEvent) + 1,
                'judul' => $data['judul'],
                'penyelenggara' => $data['penyelenggara'],
                'penulis' => Auth::user()->name,
                'kampus' => Auth::user()->kampus,
                'kota' => Auth::user()->kota,
                'kategori' => $data['kategori'],
                'scope' => $data['scope'],
                'tanggal' => $data['tanggal'],
                'waktu' => $data['waktu'],
                'lokasi' => $lokasiNama ?? 'Lokasi via Google Maps',
                'lokasi_url' => $lokasiUrl,
                'biaya' => $data['biaya'],
                'deskripsi' => $data['deskripsi'],
                'foto' => $fotoPath,
                'video' => $videoPath,
                'dibuat' => time(),
                'suka' => 0,
                'komentar' => 0,
            ];
            session(['events_baru' => $baruEvent]);

            return redirect()->route('akun.index', ['tab' => 'postingan'])->with('sukses', 'Event berhasil dipublikasikan.');
        }

        // Postingan biasa
        $data = $request->validate([
            'scope' => 'required|in:Kota,Kampus',
            'konten' => 'required|string|min:20|max:500',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-matroska|max:51200',
            'lokasi' => 'nullable|string|max:500',
            'lokasi_nama' => 'nullable|string|max:255',
        ], [
            'scope.required' => 'Pilih forum tujuan topik Anda.',
            'scope.in' => 'Pilih salah satu forum yang tersedia: Forum Kota atau Forum Kampus.',
            'konten.required' => 'Isi topik tidak boleh kosong.',
            'konten.min' => 'Isi topik minimal 20 karakter.',
            'konten.max' => 'Isi topik maksimal 500 karakter.',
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
            'konten' => $data['konten'],
            'foto' => $fotoPath,
            'video' => $videoPath,
            'lokasi' => $lokasiUrl,
            'lokasi_nama' => $lokasiNama,
        ]);

        return redirect()->route('akun.index', ['tab' => 'postingan'])
            ->with('sukses', 'Postingan berhasil diterbitkan.');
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
    
    public function edit(int $id)
    {
        $post = Post::findOrFail($id);
        abort_if($post->user_id !== Auth::id(), 403);

        return view('post.edit', [
            'post' => $post,
            'daftarProdi' => DummyData::daftarProdi(),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $post = Post::findOrFail($id);
        abort_if($post->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'scope' => 'required|in:Kota,Kampus',
            'konten' => 'required|string|min:20|max:500',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/x-matroska|max:51200',
            'lokasi' => 'nullable|string|max:500',
            'lokasi_nama' => 'nullable|string|max:255',
        ], [
            'scope.required' => 'Pilih forum tujuan topik Anda.',
            'scope.in' => 'Pilih salah satu forum yang tersedia: Forum Kota atau Forum Kampus.',
            'konten.required' => 'Isi topik tidak boleh kosong.',
            'konten.min' => 'Isi topik minimal 20 karakter.',
            'konten.max' => 'Isi topik maksimal 500 karakter.',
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
            'konten' => $data['konten'],
            'foto' => $fotoPath,
            'video' => $videoPath,
            'lokasi' => $lokasiUrl,
            'lokasi_nama' => $lokasiNama,
        ]);

        return redirect()->route('akun.index', ['tab' => 'postingan'])
            ->with('sukses', 'Postingan berhasil diperbarui.');
    }}
