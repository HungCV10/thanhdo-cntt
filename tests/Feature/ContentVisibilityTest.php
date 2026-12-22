<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\StudentProject;
use Tests\TestCase;

class ContentVisibilityTest extends TestCase
{
    public function test_only_due_published_posts_are_public(): void
    {
        $this->freezeTime();
        $author = $this->createUser('admin');
        $category = Category::create(['name' => 'Tin tức', 'slug' => 'tin-tuc-su-kien']);
        $dates = [
            'fixture-draft' => now()->subDay(),
            'fixture-future' => now()->addDay(),
            'fixture-undated' => null,
            'fixture-live' => now(),
        ];

        foreach ($dates as $slug => $date) {
            Post::create([
                'user_id' => $author->id,
                'category_id' => $category->id,
                'title' => $slug,
                'slug' => $slug,
                'content' => 'Nội dung thử nghiệm',
                'status' => $slug === 'fixture-draft' ? 'draft' : 'published',
                'published_at' => $date,
            ]);
        }

        $hidden = ['fixture-draft', 'fixture-future', 'fixture-undated'];
        foreach ($hidden as $slug) {
            $this->get(route('posts.show', $slug))->assertNotFound();
        }

        foreach ([
            route('home'),
            route('posts.index'),
            route('posts.index', ['q' => 'fixture']),
            route('posts.category', $category->slug),
            route('posts.show', 'fixture-live'),
            route('sitemap'),
        ] as $url) {
            $this->get($url)->assertOk()->assertSee('fixture-live')->assertDontSee($hidden);
        }

        $this->travel(1)->day();
        $this->get(route('posts.show', 'fixture-future'))->assertOk();
    }

    public function test_private_projects_are_hidden_from_public_routes(): void
    {
        foreach (['project-hidden' => false, 'project-visible' => true] as $slug => $visible) {
            StudentProject::create(['title' => $slug, 'slug' => $slug, 'is_public' => $visible]);
        }

        $this->get(route('projects.show', 'project-hidden'))->assertNotFound();
        $this->get(route('projects.show', 'project-visible'))->assertOk()->assertSee('project-visible');
        foreach (['home', 'projects.index', 'sitemap'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('project-visible')->assertDontSee('project-hidden');
        }
    }
}
