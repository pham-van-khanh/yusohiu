<section style="padding: 1.5rem 0;">
    <h2>{{ $section->title }}</h2>
    <p>{{ $data['description'] ?? '' }}</p>
    <div>
        @foreach(($data['media_urls'] ?? []) as $url)
            <img src="{{ $url }}" alt="gallery item" style="max-width: 220px; border-radius: 12px; margin-right: .75rem;" loading="lazy"/>
        @endforeach
    </div>
</section>
