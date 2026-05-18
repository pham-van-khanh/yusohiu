<section style="padding: 1.5rem 0; display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
    <img src="{{ $data['image_url'] ?? '' }}" alt="{{ $data['image_alt'] ?? '' }}" style="width: 100%; border-radius: 14px;" loading="lazy"/>
    <div>
        <h3>{{ $data['heading'] ?? $section->title }}</h3>
        <p>{{ $data['body'] ?? '' }}</p>
    </div>
</section>
