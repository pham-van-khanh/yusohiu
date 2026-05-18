<section style="background: {{ $tokens['colors']['bg'] ?? '#0b0b0f' }}; color: {{ $tokens['colors']['text'] ?? '#fff' }}; padding: 3rem 1rem;">
    <header style="max-width: 960px; margin: 0 auto 2rem;">
        <h1 style="font-size: 3rem; margin-bottom: .5rem;">{{ $post->title }}</h1>
        <p style="opacity: .8;">{{ $post->excerpt }}</p>
    </header>

    @php($renderer = app(\App\Services\Rendering\SectionRenderer::class))
    @foreach($post->sections->where('is_visible', true)->sortBy('sort_order') as $section)
        @include($renderer->resolveView($section), $renderer->payload($section, $post->template))
    @endforeach
</section>
