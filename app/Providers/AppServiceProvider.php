<?php
namespace App\Providers;
use Illuminate\Support\Facades\Schema; // <-- Tambahkan ini
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Schema::defaultStringLength(191); // <-- Tambahkan ini
    }
}