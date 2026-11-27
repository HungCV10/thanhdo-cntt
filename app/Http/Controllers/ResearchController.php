<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\ResearchProject;

class ResearchController extends Controller
{
    public function index()
    {
        $type = request('type');
        $year = request('year');

        $researches = ResearchProject::query()
            ->when($type === 'project' || $type === 'research', fn ($q) => $q->whereIn('type', ['project', 'research']))
            ->when($type === 'paper', fn ($q) => $q->where('type', 'paper'))
            ->when($year && is_numeric($year), fn ($q) => $q->where('year', (int) $year))
            ->latest()
            ->paginate(3, ['*'], 'page')
            ->withQueryString();

        $researchPosts = Post::with(['category', 'author'])
            ->published()
            ->whereHas('category', fn ($q) => $q->whereIn('slug', [
                'nghien-cuu-khoa-hoc',
            ]))
            ->latest('published_at')
            ->paginate(3, ['*'], 'post_page')
            ->withQueryString();

        return view('pages.research.index', compact('researches', 'researchPosts'));
    }

    public function show(string $slug)
    {
        $research = ResearchProject::where('slug', $slug)->firstOrFail();
        return view('pages.research.show', compact('research'));
    }
}
