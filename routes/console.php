<?php

use App\Models\TindakanModerasi;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(fn () => TindakanModerasi::eksekusiHapusJatuhTempo())
    ->everyMinute()
    ->name('eksekusi-hapus-akun')
    ->withoutOverlapping();