<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\StudentProject;

class StudentProjectController extends Controller
{
    public function index()
    {
        $projects = StudentProject::public()
            ->latest()
            ->paginate(3, ['*'], 'page')
            ->withQueryString();

        $projectPosts = Post::with(['category', 'author'])
            ->published()
            ->whereHas('category', fn ($q) => $q->whereIn('slug', [
                'do-an-sinh-vien-thadoer',
            ]))
            ->latest('published_at')
            ->paginate(3, ['*'], 'post_page')
            ->withQueryString();

        return view('pages.projects.index', compact('projects', 'projectPosts'));
    }

    public function show(string $slug)
    {
        $project = StudentProject::public()->where('slug', $slug)->firstOrFail();
        return view('pages.projects.show', compact('project'));
    }
}
