<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\StudentProject;
use App\Models\ResearchProject;
use App\Models\Partner;
use App\Models\Event;

/**
 * HomeController – Xử lý trang chủ Cổng thông tin Khoa CNTT
 * URL: GET /
 */
class HomeController extends Controller
{
    public function index()
    {
        // Lấy bài viết tiêu điểm + danh sách tin mới nhất
        $latestPosts = Post::with(['category', 'author'])
            ->published()
            ->latest('published_at')
            ->take(6)
            ->get();

        // Lấy danh sách Thông báo học vụ (nếu có chuyên mục thong-bao, nếu chưa đủ thì lấy các bài mới nhất)
        $noticeCategory = Category::where('slug', 'thong-bao')->first();
        $announcements = Post::with('category')
            ->published()
            ->when($noticeCategory, fn ($q) => $q->where('category_id', $noticeCategory->id))
            ->latest('published_at')
            ->take(5)
            ->get();

        if ($announcements->isEmpty()) {
            $announcements = $latestPosts->take(5);
        }

        // Lấy 3 đồ án sinh viên nổi bật
        $featuredProjects = StudentProject::public()
            ->latest()
            ->take(3)
            ->get();

        // Lấy 4 đề tài nghiên cứu khoa học
        $featuredResearch = ResearchProject::latest()
            ->take(4)
            ->get();

        // Lấy đối tác doanh nghiệp
        $partners = Partner::orderBy('sort_order')
            ->take(12)
            ->get();

        // Lấy 3 sự kiện sắp tới
        $upcomingEvents = Event::upcoming()->take(3)->get();

        return view('pages.home.index', compact(
            'latestPosts',
            'announcements',
            'featuredProjects',
            'featuredResearch',
            'partners',
            'upcomingEvents'
        ));
    }
}
