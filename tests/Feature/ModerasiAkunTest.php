<?php

use App\Models\Notifikasi;
use App\Models\Post;
use App\Models\TindakanModerasi;
use App\Models\User;
use Illuminate\Support\Carbon;

afterEach(fn () => Carbon::setTestNow());

function adminUntukModerasi(): User
{
    return User::where('role', 'admin')->firstOrFail();
}

test('admin bisa suspend pengguna dan pengguna diberi notifikasi peringatan', function () {
    $pengguna = User::factory()->create();

    $this->actingAs(adminUntukModerasi())
        ->post(route('admin.pengguna.tindak', $pengguna->id), [
            'tindakan' => 'suspend',
            'alasan' => 'Spam berulang',
        ])
        ->assertSessionHas('sukses')
        ->assertSessionHasNoErrors();

    expect($pengguna->refresh()->status_akun)->toBe('suspend');

    $this->assertDatabaseHas('tindakan_moderasi', [
        'user_id' => $pengguna->id,
        'jenis' => TindakanModerasi::JENIS_SUSPEND,
        'status' => TindakanModerasi::STATUS_BERLAKU,
    ]);

    $this->assertDatabaseHas('notifikasi', [
        'user_id' => $pengguna->id,
        'tipe' => Notifikasi::TIPE_PERINGATAN,
    ]);
});

test('suspend wajib menyertakan alasan', function () {
    $pengguna = User::factory()->create();

    $this->actingAs(adminUntukModerasi())
        ->post(route('admin.pengguna.tindak', $pengguna->id), [
            'tindakan' => 'suspend',
        ])
        ->assertSessionHasErrors('alasan');

    expect($pengguna->refresh()->status_akun)->toBe('aktif');
});

test('suspend terjadwal hapus bisa dibanding sebelum jadwal dan dihapus setelah jatuh tempo', function () {
    Carbon::setTestNow(now());
    $pengguna = User::factory()->create();

    $this->actingAs(adminUntukModerasi())
        ->post(route('admin.pengguna.tindak', $pengguna->id), [
            'tindakan' => 'suspend_hapus',
            'alasan' => 'Pelanggaran berat',
            'tenggang_hari' => 3,
        ])
        ->assertSessionHasNoErrors();

    $tindakan = TindakanModerasi::where('user_id', $pengguna->id)->firstOrFail();

    expect($tindakan->hapus_pada)->not->toBeNull();
    expect($tindakan->bisaBanding())->toBeTrue();

    Carbon::setTestNow(now()->addDays(4));

    expect($tindakan->fresh()->bisaBanding())->toBeFalse();
    expect(TindakanModerasi::eksekusiHapusJatuhTempo())->toBe(1);
    expect($pengguna->refresh()->status_akun)->toBe('dihapus');
    expect($tindakan->fresh()->status)->toBe(TindakanModerasi::STATUS_DIHAPUS);
});

test('akun yang disuspend hanya bisa membuka notifikasi dan dialihkan dari halaman lain', function () {
    $pengguna = User::factory()->create();
    $pengguna->forceFill(['status_akun' => 'suspend', 'alasan_tindakan' => 'Spam'])->save();

    $this->actingAs($pengguna)
        ->get(route('post.create'))
        ->assertRedirect(route('notifikasi'))
        ->assertSessionHas('gagal');

    $this->actingAs($pengguna)
        ->get(route('notifikasi'))
        ->assertOk();
});

test('admin bisa mengaktifkan kembali akun yang disuspend', function () {
    $pengguna = User::factory()->create();

    $this->actingAs(adminUntukModerasi())
        ->post(route('admin.pengguna.tindak', $pengguna->id), [
            'tindakan' => 'suspend',
            'alasan' => 'Spam',
        ])
        ->assertSessionHasNoErrors();

    $this->actingAs(adminUntukModerasi())
        ->post(route('admin.pengguna.aktifkan', $pengguna->id))
        ->assertSessionHas('sukses');

    expect($pengguna->refresh()->status_akun)->toBe('aktif');

    $this->assertDatabaseHas('tindakan_moderasi', [
        'user_id' => $pengguna->id,
        'status' => TindakanModerasi::STATUS_DIBATALKAN,
    ]);
});

test('pengguna biasa tidak bisa menindak atau mengaktifkan akun lain', function () {
    $pengguna = User::factory()->create();
    $target = User::factory()->create();

    $this->actingAs($pengguna)
        ->post(route('admin.pengguna.tindak', $target->id), [
            'tindakan' => 'suspend',
            'alasan' => 'Percobaan',
        ])
        ->assertForbidden();

    $this->actingAs($pengguna)
        ->post(route('admin.pengguna.aktifkan', $target->id))
        ->assertForbidden();

    expect($target->refresh()->status_akun)->toBe('aktif');
});

test('banding postingan yang diterima admin memulihkan postingan', function () {
    $pengguna = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $pengguna->id]);

    $this->actingAs(adminUntukModerasi())
        ->delete(route('admin.postingan.destroy', $post->id), ['alasan' => 'Konten tidak pantas'])
        ->assertRedirect(route('admin.postingan'));

    $tindakan = TindakanModerasi::where('post_id', $post->id)->firstOrFail();

    $this->actingAs($pengguna)
        ->post(route('banding.store', $tindakan->id), [
            'isi_banding' => 'Postingan ini hanya membahas tugas kuliah, mohon ditinjau ulang.',
        ])
        ->assertSessionHas('sukses');

    $this->actingAs(adminUntukModerasi())
        ->patch(route('admin.banding.putuskan', $tindakan->id), ['keputusan' => 'terima'])
        ->assertSessionHasNoErrors();

    $this->assertNotSoftDeleted('posts', ['id' => $post->id]);

    $this->assertDatabaseHas('tindakan_moderasi', [
        'id' => $tindakan->id,
        'banding_status' => TindakanModerasi::BANDING_DITERIMA,
        'status' => TindakanModerasi::STATUS_DIBATALKAN,
    ]);

    $this->assertDatabaseHas('notifikasi', [
        'user_id' => $pengguna->id,
        'tipe' => Notifikasi::TIPE_BANDING,
    ]);
});

test('banding yang ditolak admin tetap menghapus postingan', function () {
    $pengguna = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $pengguna->id]);

    $this->actingAs(adminUntukModerasi())
        ->delete(route('admin.postingan.destroy', $post->id), ['alasan' => 'Konten tidak pantas']);

    $tindakan = TindakanModerasi::where('post_id', $post->id)->firstOrFail();

    $this->actingAs($pengguna)
        ->post(route('banding.store', $tindakan->id), [
            'isi_banding' => 'Saya merasa postingan ini sudah sesuai aturan forum.',
        ]);

    $this->actingAs(adminUntukModerasi())
        ->patch(route('admin.banding.putuskan', $tindakan->id), [
            'keputusan' => 'tolak',
            'catatan_admin' => 'Konten tetap melanggar aturan.',
        ])
        ->assertSessionHasNoErrors();

    $this->assertSoftDeleted('posts', ['id' => $post->id]);

    $this->assertDatabaseHas('tindakan_moderasi', [
        'id' => $tindakan->id,
        'banding_status' => TindakanModerasi::BANDING_DITOLAK,
        'status' => TindakanModerasi::STATUS_BERLAKU,
    ]);
});

test('banding tidak bisa diajukan dua kali untuk tindakan yang sama', function () {
    $pengguna = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $pengguna->id]);

    $this->actingAs(adminUntukModerasi())
        ->delete(route('admin.postingan.destroy', $post->id), ['alasan' => 'Spam']);

    $tindakan = TindakanModerasi::where('post_id', $post->id)->firstOrFail();
    $isiBanding = ['isi_banding' => 'Mohon postingan saya ditinjau kembali oleh admin.'];

    $this->actingAs($pengguna)->post(route('banding.store', $tindakan->id), $isiBanding);

    $this->actingAs($pengguna)
        ->post(route('banding.store', $tindakan->id), $isiBanding)
        ->assertSessionHasErrors('isi_banding');
});
