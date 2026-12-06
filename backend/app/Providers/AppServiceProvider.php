<?php

namespace App\Providers;

use App\Models\TokenAcesso;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        
    }

    public function boot(): void
    {
        Sanctum::usePersonalAccessTokenModel(TokenAcesso::class);

        Mail::extend('mailtrap-http', function () {
            return new \App\Mail\TransporteMailtrapHttp((string) config('services.mailtrap.token'));
        });
    }
}
