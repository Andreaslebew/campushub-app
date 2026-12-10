<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Kota;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $this->simpanTujuanSebelumAuth($request);

        $kampusPerKota = Kota::peta();

        return view('auth.register', [
            'daftarKota' => array_keys($kampusPerKota),
            'kampusPerKota' => $kampusPerKota,
            'daftarProdi' => config('akademik.prodi'),
        ]);
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $kampusPerKota = Kota::peta();
        $kotaTerpilih = (string) $request->input('kota', '');
        $kampusDiKotaTerpilih = $kampusPerKota[$kotaTerpilih] ?? [];

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'regex:/^[0-9]+$/', 'max:20', 'unique:'.User::class.',nim'],
            'prodi' => ['required', 'string', Rule::in(config('akademik.prodi'))],
            'kota' => ['required', 'string', Rule::in(array_keys($kampusPerKota))],
            'kampus' => ['required', 'string', Rule::in($kampusDiKotaTerpilih)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'nim.regex' => 'NIM hanya boleh berisi angka.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'kota' => $request->kota,
            'kampus' => $request->kampus,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended(route('home', absolute: false));
    }
}
