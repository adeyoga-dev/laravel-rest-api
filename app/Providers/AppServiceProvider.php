<?php

namespace App\Providers;

use App\Http\Resources\QuoteResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // untuk list wrapping tetap ada dan hanya diterapkan untuk single resource

        //spesifik untuk QuoteResource
        // QuoteResource::withoutWrapping(); // Menghilangkan pembungkus data pada response JSON

        //semua resource
        JsonResource::withoutWrapping(); // Menghilangkan pembungkus data pada response JSON untuk semua resource
    }
}
