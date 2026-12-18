<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Kota;
use App\Support\DummyData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $kampusPerKota = Kota::peta();

        return view('profile.edit', [
            'user' => $request->user(),
            'daftarKota' => array_keys($kampusPerKota),
            'kampusPerKota' => $kampusPerKota,
            'daftarProdi' => DummyData::daftarProdi(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Mengunggah atau mengganti foto profil. Foto lama dihapus dari server.
     */
    public function updateFoto(Request $request): RedirectResponse
    {
        $request->validate([
            'foto_profil' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto_profil.required' => __('app.c_foto_bukan_gambar'),
            'foto_profil.image' => __('app.c_foto_bukan_gambar'),
            'foto_profil.mimes' => __('app.c_foto_format'),
            'foto_profil.max' => __('app.c_foto_terlalu_besar'),
        ]);

        $user = $request->user();
        $file = $request->file('foto_profil');
        $nama = time().'_'.uniqid().'.'.$file->extension();
        $file->move(public_path('uploads/profil'), $nama);

        $fotoLama = $user->foto_profil;
        $user->forceFill(['foto_profil' => '/uploads/profil/'.$nama])->save();
        $this->hapusFotoDiServer($fotoLama);

        return back()->with('sukses', __('app.foto_profil_diperbarui'));
    }

    /**
     * Menghapus foto profil dan kembali ke inisial nama.
     */
    public function destroyFoto(Request $request): RedirectResponse
    {
        $user = $request->user();
        $fotoLama = $user->foto_profil;
        $user->forceFill(['foto_profil' => null])->save();
        $this->hapusFotoDiServer($fotoLama);

        return back()->with('sukses', __('app.foto_profil_dihapus'));
    }

    private function hapusFotoDiServer(?string $path): void
    {
        // Hanya file di folder foto profil yang boleh dihapus.
        if (! $path || ! str_starts_with($path, '/uploads/profil/')) {
            return;
        }

        $lokasi = public_path(ltrim($path, '/'));
        if (is_file($lokasi)) {
            unlink($lokasi);
        }
    }
}
