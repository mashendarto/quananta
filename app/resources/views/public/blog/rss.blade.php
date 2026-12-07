@php echo '<?xml version="1.0" encoding="UTF-8"?>'."\n"; @endphp
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ __('site.blog.title') }} — {{ config('app.name', 'Quananta') }}</title>
        <link>{{ localized_route('blog', [], default_locale()) }}</link>
        <description>{{ __('site.blog.subtitle') }}</description>
        <language>{{ default_locale() }}</language>
        <atom:link href="{{ localized_route('blog.rss', [], default_locale()) }}" rel="self" type="application/rss+xml"/>
        @foreach($posts as $post)
            <item>
                <title>{{ $post->title }}</title>
                <link>{{ localized_route('blog.show', $post, default_locale()) }}</link>
                <guid isPermaLink="true">{{ localized_route('blog.show', $post, default_locale()) }}</guid>
                @if($post->published_at)
                    <pubDate>{{ $post->published_at->toRfc2822String() }}</pubDate>
                @endif
                @if($post->author)
                    <author>{{ $post->author->email }} ({{ $post->author->name }})</author>
                @endif
                <description>{{ $post->excerpt }}</description>
                @foreach($post->tags ?? [] as $tag)
                    <category>{{ $tag }}</category>
                @endforeach
            </item>
        @endforeach
    </channel>
</rss>
