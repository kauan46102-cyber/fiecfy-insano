<?php

namespace App\Providers;

use App\Models\TokenAcesso;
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
    }
}
