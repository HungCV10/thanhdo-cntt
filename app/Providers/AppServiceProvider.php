<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\User;
use App\Observers\AdminModelObserver;
use App\Observers\PostHistoryObserver;
use App\Services\AdminAudit;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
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
        Post::observe(PostHistoryObserver::class);
        User::observe(AdminModelObserver::class);
        Category::observe(AdminModelObserver::class);
        SiteSetting::observe(AdminModelObserver::class);
        Event::listen(Login::class, function (Login $event): void {
            if ($event->user instanceof User && $event->user->isAdmin() && $event->user->is_active) {
                app(AdminAudit::class)->record('user.login', $event->user, actor: $event->user);
            }
        });
        Event::listen(Logout::class, function (Logout $event): void {
            if ($event->user instanceof User && $event->user->isAdmin()) {
                app(AdminAudit::class)->record('user.logout', $event->user, actor: $event->user);
            }
        });
        Filament::serving(function (): void {
            if (Filament::getCurrentPanel()?->getId() === 'admin') {
                app()->setLocale('vi');
            }
        });

        // Livewire nhận tệp trước khi Filament áp dụng disk của từng trường.
        if ((config('livewire.temporary_file_upload.disk') ?: config('filesystems.default')) === 'public') {
            config(['livewire.temporary_file_upload.disk' => 'local']);
        }
    }
}
