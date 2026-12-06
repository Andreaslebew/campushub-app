<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kota extends Model
{
    protected $table = 'kota';

    protected $fillable = ['nama'];

    public function kampus(): HasMany
    {
        return $this->hasMany(Kampus::class)->orderBy('nama');
    }

    /**
     * Peta kota => daftar kampus, dipakai dropdown pendaftaran.
     *
     * @return array<string, array<int, string>>
     */
    public static function peta(): array
    {
        return static::with('kampus')->orderBy('nama')->get()
            ->mapWithKeys(fn (Kota $kota) => [$kota->nama => $kota->kampus->pluck('nama')->all()])
            ->all();
    }
}