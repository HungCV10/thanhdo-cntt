<?php

namespace App\Filament\Widgets;

use App\Enums\PostPublicationState;
use App\Filament\Resources\ConsultationRequests\ConsultationRequestResource;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Posts\PostResource;
use App\Models\ConsultationRequest;
use App\Models\Event;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static ?bool $isLazyLoaded = false;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $drafts = Post::inPublicationState(PostPublicationState::Draft)->count();
        $scheduled = Post::inPublicationState(PostPublicationState::Scheduled)->count();
        $published = Post::published()->count();
        $needsReview = Post::inPublicationState(PostPublicationState::NeedsReview)->count();
        $unreadContacts = ConsultationRequest::where('status', 'new')->count();
        $upcomingEvents = Event::upcoming()->where('start_datetime', '>=', now())->count();

        return [
            Stat::make('Bản nháp', $drafts)
                ->description('Kiểm tra và xuất bản')
                ->icon('heroicon-o-document-text')
                ->url(PostResource::getUrl('index', ['tab' => 'draft'])),
            Stat::make('Đã lên lịch', $scheduled)
                ->description('Chưa đến thời điểm đăng')
                ->icon('heroicon-o-clock')->color('info')
                ->url(PostResource::getUrl('index', ['tab' => 'scheduled'])),
            Stat::make('Bài đang công khai', $published)
                ->description('Hiển thị trên website')
                ->icon('heroicon-o-check-circle')->color('success')
                ->url(PostResource::getUrl('index', ['tab' => 'published'])),
            Stat::make('Bài cần kiểm tra', $needsReview)
                ->description($needsReview ? 'Có trạng thái hoặc ngày đăng cần chỉnh' : 'Không có bài thiếu ngày hoặc trạng thái')
                ->icon('heroicon-o-exclamation-circle')
                ->color($needsReview ? 'warning' : 'gray')
                ->url(PostResource::getUrl('index', ['tab' => 'needs_review'])),
            Stat::make('Liên hệ mới', $unreadContacts)
                ->description('Yêu cầu chưa tiếp nhận')
                ->icon('heroicon-o-envelope')->color($unreadContacts ? 'warning' : 'gray')
                ->url(ConsultationRequestResource::getUrl('index', ['filters' => ['status' => ['value' => 'new']]])),
            Stat::make('Sự kiện sắp tới', $upcomingEvents)
                ->description('Sự kiện chưa đến giờ bắt đầu')
                ->icon('heroicon-o-calendar-days')->color('info')
                ->url(EventResource::getUrl('index')),
        ];
    }
}
