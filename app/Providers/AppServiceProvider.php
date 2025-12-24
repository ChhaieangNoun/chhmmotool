<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // 1. Force HTTPS for your domain
        URL::forceScheme('https');

        // 2. Fix the subdirectory path for Livewire
        $basePath = '/public'; 

        Livewire::setScriptRoute(function ($handle) use ($basePath) {
            return Route::get($basePath . '/livewire/livewire.js', $handle);
        });

        Livewire::setUpdateRoute(function ($handle) use ($basePath) {
            return Route::post($basePath . '/livewire/update', $handle);
        });
    }
}