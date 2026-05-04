<?php

namespace App\Providers;

use App\Models\KpCase;
use App\Models\LaporanKp;
use App\Models\PendaftaranKp;
use App\Models\PendaftaranSeminarHasilKp;
use App\Models\ProposalKp;
use App\Models\SuratPermohonanKp;
use App\Models\User;
use App\Observers\KpCaseObserver;
use App\Observers\PendaftaranKpObserver;
use App\Observers\PendaftaranSeminarHasilKpObserver;
use App\Observers\PenentuanPembimbingObserver;
use App\Observers\SuratPermohonanKpObserver;
use App\Observers\VerifikasiLaporanObserver;
use App\Observers\VerifikasiProposalObserver;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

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
        Vite::prefetch(concurrency: 3);
        KpCase::observe(KpCaseObserver::class);
        PendaftaranKp::observe(PendaftaranKpObserver::class);
        KpCase::observe(PenentuanPembimbingObserver::class);
        ProposalKp::observe(VerifikasiProposalObserver::class);
        SuratPermohonanKp::observe(SuratPermohonanKpObserver::class);
        LaporanKp::observe(VerifikasiLaporanObserver::class);
        PendaftaranSeminarHasilKp::observe(PendaftaranSeminarHasilKpObserver::class);

        Gate::before(function (User $user, string $ability) {
            if ($user->isKoorpro()) {
                return true;
            }

            return null;
        });
    }
}
