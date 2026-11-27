<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;

class TelegramConnectionProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Http::macro('telegram', function () {
            return Http::timeout(35)
            ->connectTimeout(25)
            /*->withOptions([
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                CURLOPT_TIMEOUT_MS => 35000,
                CURLOPT_CONNECTTIMEOUT_MS => 35000
            ])*/
            ->retry(5, 2000);
        });
    }
}
