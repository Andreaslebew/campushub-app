<?php

use App\Models\LaporanAkun;
use App\Models\User;

test('pengguna bisa melaporkan akun lain dan laporan ganda tidak tercatat dua kali', function () {
    $pelapor = User::factory()->create();
    $terlapor = User::factory()->create();

    $this->actingAs($pelapor)
        ->post(route('pengguna.lapor', $terlapor->id), ['alasan' => 'Spam'])
        ->assertSessionHas('sukses');

    $this->actingAs($pelapor)
        ->post(route('pengguna.lapor', $terlapor->id), ['alasan' => 'Spam']);

    $this->assertDatabaseCount('laporan_akuns', 1);
    $this->assertDatabaseHas('laporan_akuns', [
        'terlapor_id' => $terlapor->id,
        'pelapor_id' => $pelapor->id,
        'status' => LaporanAkun::STATUS_MENUNGGU,
    ]);
});

test('pengguna tidak bisa melaporkan akunnya sendiri', function () {
    $pengguna = User::factory()->create();

    $this->actingAs($pengguna)
        ->post(route('pengguna.lapor', $pengguna->id), ['alasan' => 'Spam'])
        ->assertForbidden();

    $this->assertDatabaseCount('laporan_akuns', 0);
});

test('akun admin tidak bisa dilaporkan', function () {
    $admin = User::where('role', 'admin')->firstOrFail();
    $pelapor = User::factory()->create();

    $this->actingAs($pelapor)
        ->post(route('pengguna.lapor', $admin->id), ['alasan' => 'Spam'])
        ->assertForbidden();

    $this->assertDatabaseCount('laporan_akuns', 0);
});

test('tamu tidak bisa melaporkan akun', function () {
    $terlapor = User::factory()->create();

    $this->post(route('pengguna.lapor', $terlapor->id), ['alasan' => 'Spam'])
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('laporan_akuns', 0);
});

test('admin bisa menindaklanjuti laporan akun dan melihatnya di daftar laporan', function () {
    $admin = User::where('role', 'admin')->firstOrFail();
    $laporan = LaporanAkun::create([
        'terlapor_id' => User::factory()->create()->id,
        'pelapor_id' => User::factory()->create()->id,
        'alasan' => 'Penipuan',
        'status' => LaporanAkun::STATUS_MENUNGGU,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.laporan', ['jenis' => 'akun']))
        ->assertOk()
        ->assertSee($laporan->terlapor->name);

    $this->actingAs($admin)
        ->patch(route('admin.laporan-akun.update', $laporan->id), ['status' => LaporanAkun::STATUS_DITINDAK])
        ->assertSessionHas('sukses');

    $this->assertDatabaseHas('laporan_akuns', ['id' => $laporan->id, 'status' => LaporanAkun::STATUS_DITINDAK]);
});
