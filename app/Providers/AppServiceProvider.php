<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Backup;
use App\Models\Permintaan;
use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $data = Backup::all();
            $datum = Permintaan::all();
            $peminjaman = Peminjaman::all();
            $a = Alat::all();
            $view->with([
                'data' => $data,
                'datum' => $datum,
                'peminjaman' => $peminjaman,
                'a' => $a
            ]);
        });
        Paginator::useBootstrap();
    }
}
