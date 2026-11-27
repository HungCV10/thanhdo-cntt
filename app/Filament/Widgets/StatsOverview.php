<?php

namespace App\Filament\Widgets;

use App\Models\ConsultationRequest;
use App\Models\Event;
use App\Models\Partner;
use App\Models\Post;
use App\Models\ResearchProject;
use App\Models\StudentProject;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $publishedPosts = Post::where('status', 'published')->count();
        $draftPosts = Post::where('status', 'draft')->count();

        $totalProjects = StudentProject::count();
        $featuredProjects = StudentProject::where('is_featured', true)->count();

        $researchCount = ResearchProject::count();
        $partnerCount = Partner::count();
        $upcomingEvents = Event::count();
        $unreadContacts = ConsultationRequest::where('status', 'new')->count();

        return [
            Stat::make('Bài viết & Tin tức Khoa', $publishedPosts . ' bài đã đăng')
                ->description($draftPosts > 0 ? "Đang có {$draftPosts} bản nháp chờ duyệt" : "Sự kiện học thuật: {$upcomingEvents} chương trình")
                ->color('primary'),

            Stat::make('Đồ án Sinh viên (KHDL & HTTT)', $totalProjects . ' đồ án')
                ->description("Đồ án tiêu biểu: {$featuredProjects} công trình")
                ->color('info'),

            Stat::make('Đề tài NCKH & Công bố', $researchCount . ' công trình')
                ->description("Sự kiện & Hội thảo: {$upcomingEvents} chương trình")
                ->color('success'),

            Stat::make('Đối tác & Hộp thư Liên hệ', $partnerCount . ' đơn vị đối tác')
                ->description($unreadContacts > 0 ? "Có {$unreadContacts} thư liên hệ mới cần xử lý" : 'Tất cả thư liên hệ đã được phản hồi')
                ->color($unreadContacts > 0 ? 'warning' : 'primary'),
        ];
    }
}
