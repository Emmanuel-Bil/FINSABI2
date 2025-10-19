<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\CycleTontine;
use App\Observers\CycleTontineObserver;
use App\Models\Remboursement;
use App\Observers\RemboursementObserver;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        Schema::defaultStringLength(191);
        CycleTontine::observe(CycleTontineObserver::class);
        Remboursement::observe(RemboursementObserver::class);


        if (env('APP_DEBUG')) {
            DB::listen(function ($query) {
                if ($query->time > 100) { // >100ms considéré comme lent
                    Log::debug('🐢 Requête lente détectée', [
                        'sql' => $query->sql,
                        'bindings' => $query->bindings,
                        'time_ms' => $query->time,
                    ]);
                }
            });
        }
    }
}

