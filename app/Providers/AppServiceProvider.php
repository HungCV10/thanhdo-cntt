<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        Paginator::defaultView('components.pagination');

        // Livewire nhận tệp trước khi Filament áp dụng disk của từng trường.
        if ((config('livewire.temporary_file_upload.disk') ?: config('filesystems.default')) === 'public') {
            config(['livewire.temporary_file_upload.disk' => 'local']);
        }
    }
}
