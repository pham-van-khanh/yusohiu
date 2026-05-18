<section style="padding: 1.5rem 0; border-left: 4px solid {{ $templateTokens['colors']['accent'] ?? '#d4af37' }}; padding-left: 1rem;">
    <blockquote style="font-size: 1.4rem; font-style: italic;">“{{ $data['quote'] ?? '' }}”</blockquote>
    <p>— {{ $data['author'] ?? 'Unknown' }}</p>
</section>
