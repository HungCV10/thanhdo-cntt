<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Post;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('start_datetime', 'desc')
            ->paginate(3, ['*'], 'page')
            ->withQueryString();

        $eventPosts = Post::with(['category', 'author'])
            ->published()
            ->whereHas('category', fn ($q) => $q->whereIn('slug', [
                'tin-tuc-su-kien',
                'tin-tuc-hoat-dong-khoa',
            ]))
            ->latest('published_at')
            ->paginate(3, ['*'], 'post_page')
            ->withQueryString();

        return view('pages.events.index', compact('events', 'eventPosts'));
    }

    public function show(string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        return view('pages.events.show', compact('event'));
    }
}
