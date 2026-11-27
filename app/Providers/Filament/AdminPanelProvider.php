<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\AdminWorkdeskWidget;
use App\Filament\Widgets\LatestPostsWidget;
use App\Filament\Widgets\StatsOverview;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * AdminPanelProvider – Hệ thống Quản trị Cổng thông tin Khoa CNTT – Trường Đại học Thành Đô
 */
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->darkMode(false)
            ->maxContentWidth('full')
            ->brandName('Khoa CNTT – Đại học Thành Đô')
            ->brandLogo(fn () => view('filament.admin.brand'))
            ->brandLogoHeight('3.25rem')
            ->favicon(asset('images/logo-thanhdo.svg'))
            ->colors([
                'primary' => Color::hex('#003876'),
                'warning' => Color::hex('#f37021'),
                'danger'  => Color::Red,
                'success' => Color::Emerald,
                'info'    => Color::Sky,
            ])
            ->navigationGroups([
                NavigationGroup::make('Nội dung & Tin tức')->collapsible(false),
                NavigationGroup::make('Học thuật & Nghiên cứu')->collapsible(false),
                NavigationGroup::make('Liên hệ & Hợp tác')->collapsible(false),
                NavigationGroup::make('Hệ thống')->collapsible(false),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('filament.admin.head-styles'),
            )
            ->renderHook(
                PanelsRenderHook::TOPBAR_END,
                fn () => view('filament.admin.topbar-end'),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AdminWorkdeskWidget::class,
                StatsOverview::class,
                LatestPostsWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
