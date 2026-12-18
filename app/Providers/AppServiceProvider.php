<?php

namespace App\Providers;

use App\Models\LaporanAkun;
use App\Models\LaporanPost;
use App\Models\TindakanModerasi;
use App\Models\User;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
        URL::forceScheme('https');
        }
        
        RedirectIfAuthenticated::redirectUsing(fn () => route('home'));

        Gate::define('admin', fn (User $user): bool => $user->isAdmin());

        // Hitungan notifikasi admin (laporan dan banding yang menunggu) untuk menu admin.
        View::composer('admin._menu', function ($view) {
            $view->with([
                'jumlahLaporanMenunggu' => LaporanPost::where('status', LaporanPost::STATUS_MENUNGGU)->count()
                    + LaporanAkun::where('status', LaporanAkun::STATUS_MENUNGGU)->count(),
                'jumlahBandingMenunggu' => TindakanModerasi::where('banding_status', TindakanModerasi::BANDING_MENUNGGU)->count(),
            ]);
        });
    }
}