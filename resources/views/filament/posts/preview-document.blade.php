<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <meta http-equiv="Content-Security-Policy" content="default-src 'none'; img-src https: http:; style-src 'unsafe-inline'; form-action 'none'; base-uri 'none'">
    <title>{{ $title }}</title>
    @include('pages.posts.partials.imported-styles')
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #fff; color: #1e293b; font: 16px/1.7 'Be Vietnam Pro', Arial, sans-serif; overflow-wrap: anywhere; }
        header { background: #002b5c; color: white; border-bottom: 4px solid #f37021; padding: 32px 24px; }
        .container { width: 100%; max-width: 1024px; margin-inline: auto; }
        .category { font-size: .8rem; color: #fbbf24; margin: 0 0 12px; }
        h1 { font-size: clamp(1.5rem, 3.2vw, 2.25rem); line-height: 1.25; margin: 0 0 12px; }
        .meta { font-size: .85rem; color: #e2e8f0; margin: 0; }
        main { padding: 32px 24px; }
        .excerpt { border-left: 4px solid #003876; background: #f8fafc; padding: 16px; margin: 0 0 24px; }
        .cover { width: 100%; max-height: 480px; object-fit: cover; border-radius: 8px; margin-bottom: 24px; }
        article { line-height: 1.8; }
        article a { color: #003876; text-decoration: underline; }
        article img { max-width: 100%; height: auto; }
        article table { border-collapse: collapse; max-width: 100%; }
        article td, article th { border: 1px solid #cbd5e1; padding: .5rem; }
        article div:has(> table) { overflow-x: auto; max-width: 100%; }
        @media (max-width: 480px) {
            header, main { padding: 24px 16px; }
            .tdu-layout-academic { padding: 1rem; }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <p class="category">Tin tức &amp; Chuyên đề @if($category) / {{ $category }} @endif</p>
            <h1>{{ $title ?: 'Tiêu đề bài viết' }}</h1>
            <p class="meta">{{ $author }} @if($date) · {{ $date }} @endif</p>
        </div>
    </header>
    <main class="container">
        @if($thumbnailUrl && ! $freeform)
            <img class="cover" src="{{ $thumbnailUrl }}" alt="{{ $title }}">
        @endif
        @if($excerpt && ! $freeform)
            <p class="excerpt">{{ $excerpt }}</p>
        @endif
        <article>{!! $safeContent !!}</article>
    </main>
</body>
</html>
