<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class KomentarEvent extends Model
{
    protected $table = 'komentar_events';

    protected $fillable = ['event_id', 'induk_id', 'user_id', 'isi', 'foto', 'video', 'lokasi', 'lokasi_nama'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Seluruh komentar sebuah event dalam bentuk pohon. Setiap komentar membawa balasannya lewat kunci 'balasan'.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function pohonUntukEvent(int $eventId): array
    {
        $turunan = static::with('user')
            ->where('event_id', $eventId)
            ->whereNotNull('induk_id')
            ->orderBy('id')
            ->get()
            ->groupBy('induk_id');

        return static::with('user')
            ->where('event_id', $eventId)
            ->whereNull('induk_id')
            ->orderBy('id')
            ->get()
            ->map(fn (KomentarEvent $k) => $k->keArrayDenganBalasan($turunan))
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int|string, Collection<int, KomentarEvent>>  $turunan
     */
    public function keArrayDenganBalasan(Collection $turunan): array
    {
        $data = $this->keArray();
        $data['balasan'] = ($turunan->get($this->id) ?? collect())
            ->map(fn (KomentarEvent $anak) => $anak->keArrayDenganBalasan($turunan))
            ->values()
            ->all();

        return $data;
    }

    /**
     * Uid berawalan "e" dipakai agar id komentar event tidak tertukar dengan id komentar postingan.
     */
    public function keArray(): array
    {
        return [
            'uid' => 'e'.$this->id,
            'penulis' => $this->user?->name ?? 'Pengguna',
            'isi' => $this->isi ?? '',
            'waktu' => $this->created_at->diffForHumans(),
            'diedit' => false,
            'milik_saya' => false,
            'foto' => $this->foto,
            'video' => $this->video,
            'lokasi' => $this->lokasi,
            'lokasi_nama' => $this->lokasi_nama,
        ];
    }
}
