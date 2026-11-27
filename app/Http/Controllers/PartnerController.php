<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Post;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::orderBy('sort_order')
            ->paginate(6, ['*'], 'page')
            ->withQueryString();

        $willPosts = Post::with(['category', 'author'])
            ->published()
            ->whereHas('category', fn ($q) => $q->whereIn('slug', [
                'hoc-ky-doanh-nghiep-will',
                'hop-tac-quoc-te',
            ]))
            ->latest('published_at')
            ->paginate(3, ['*'], 'post_page')
            ->withQueryString();

        return view('pages.partners.index', compact('partners', 'willPosts'));
    }

    public function show(string $slug)
    {
        $partner = Partner::where('slug', $slug)->firstOrFail();
        return view('pages.partners.show', compact('partner'));
    }
}
