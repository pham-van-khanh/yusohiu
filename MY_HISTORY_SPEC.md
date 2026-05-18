# My History - Project Specification

Tài liệu đặc tả chi tiết cho dự án Laravel “My History” với kiến trúc Template + Section Builder.

## A. Tóm tắt ý tưởng dự án My History

My History là một nền tảng “visual memory website” cá nhân, kết hợp:
- Blog cá nhân
- Nhật ký hình ảnh
- Album kỷ niệm
- Story timeline cuộc đời
- Gallery nghệ thuật cảm xúc

Mục tiêu cốt lõi:
1. Kể chuyện bằng hình ảnh + nội dung.
2. Mỗi bài là một “trải nghiệm thị giác” (template-based), không chỉ là bài blog đơn thuần.
3. Mỗi bài được ghép từ nhiều section linh hoạt (builder-based), giúp dựng layout sáng tạo theo từng câu chuyện.

## B. Kiến trúc Template + Section Builder

### 1) Kiến trúc hai lớp
- **Template Layer**: định nghĩa “hệ quy chiếu thiết kế” tổng thể (token màu, font, spacing, card style, motion, hero behavior, section spacing rules...).
- **Section Layer**: mỗi bài là tập hợp section có thứ tự, mỗi section có type + variant + data/style JSON.

### 2) Luồng render
1. Load Post + Template + Sections.
2. TemplateResolver chọn template view + design tokens.
3. SectionRenderer loop sections và resolve component theo `type + variant`.
4. Merge style kế thừa: `template defaults -> section type default style -> section instance style override`.
5. Render HTML cuối cùng.

### 3) Quy tắc mở rộng
- Thêm template mới: insert record + view wrapper + optional token preset.
- Thêm section type mới: insert `section_types` + view component + schema validation.
- Thêm variant mới: thêm vào `available_variants` + variant blade component.

## C. Phân biệt Template / Section Type / Section Instance / Variant

- **Template**: chủ đề visual tổng thể của post (màu, font, mood, hero, spacing).
- **Section Type**: “định nghĩa kỹ thuật” của khối nội dung (vd: gallery_slider).
- **Section Instance (PostSection)**: section thực tế gắn vào một bài cụ thể, có dữ liệu riêng.
- **Variant**: biến thể layout của một section type (vd: gallery_slider/cinematic_carousel).

Quy tắc quyết định:
- Nếu thay đổi chỉ là cách trình bày cùng semantics dữ liệu -> **thêm variant**.
- Nếu semantics dữ liệu mới, input khác bản chất -> **tạo section type mới**.

## D. Danh sách 25+ templates chi tiết

| # | Tên | Slug | Mood | Màu | Font | Hero | Section hợp | Ảnh/Animation |
|---|-----|------|------|-----|------|------|-------------|----------------|
|1|Cinematic Memory|cinematic-memory|Sâu lắng|#0B0B0F/#EAEAEA/#D4AF37|Playfair + Inter|Full-screen overlay|hero, quote, video, timeline|Parallax nhẹ, fade chậm|
|2|Soft Diary|soft-diary|Nhẹ nhàng|#FFF7F2/#F5DDE6/#7A6E75|Cormorant + Nunito|Card hero mềm|note, poem, image_text|Float-in mềm|
|3|Travel Journey|travel-journey|Phiêu lưu|#1B3A4B/#D9A441/#F5F3EE|Merriweather + Lato|Hero map overlay|map, timeline, gallery|Slide + map pin motion|
|4|Family Album|family-album|Ấm áp|#FAF3E0/#8B5E3C/#5C3D2E|Lora + Source Sans|Collage hero|polaroid, people, event|Paper flip nhẹ|
|5|Minimal Blog|minimal-blog|Tinh gọn|#FFFFFF/#111827/#6B7280|DM Serif + Inter|Text-first hero|rich_text, quote, single_image|Fade-only|
|6|Magazine Story|magazine-story|Biên tập|#F7F7F7/#111/#C62828|Bodoni Moda + Work Sans|Split hero|chapter, image_spread|Scroll reveal|
|7|Polaroid Memories|polaroid-memories|Hoài niệm|#F8F4EC/#4A3F35/#C39A6B|Special Elite + Nunito|Pinned collage|polaroid_wall|Random rotate in|
|8|Timeline Life|timeline-life|Hồi ký|#F5F5F5/#1F2937/#2563EB|Libre Baskerville + Inter|Date-centric hero|timeline, milestone|Progress line draw|
|9|Love Story|love-story|Lãng mạn|#FFF1F2/#E11D48/#9F1239|Parisienne + Poppins|Dual portrait hero|quote, letter, gallery|Soft dissolve|
|10|Adventure Log|adventure-log|Mạnh mẽ|#2D2A26/#C2A878/#6B4F2A|Oswald + Roboto|Bold cover hero|map, stats, video|Stagger reveal|
|11|Bento Gallery|bento-gallery|Hiện đại|#F8FAFC/#0F172A/#0EA5E9|Manrope + Inter|Grid hero|bento, gallery, cards|Hover lift|
|12|Yearbook|yearbook|Tổng kết|#FEFCE8/#374151/#F59E0B|Merriweather + Nunito|Year badge hero|timeline/year blocks|Flip card|
|13|Event Recap|event-recap|Sôi động|#111827/#22D3EE/#F97316|Bebas + Inter|Video hero|event schedule, gallery|Fast slide|
|14|Visual Poem|visual-poem|Nghệ thuật|#FCFBF7/#3F3F46/#A78BFA|EB Garamond + Jost|Whitespace hero|poem, image_quote|Slow blur-in|
|15|Scrapbook|scrapbook|DIY vui|#FDF6E3/#7C5A3A/#D97706|Caveat + Quicksand|Sticker hero|note, tape, doodle|Sticker pop|
|16|Retro Film|retro-film|Film cũ|#2B2A28/#E5D3B3/#A16207|Courier Prime + Lora|Film frame hero|film_strip, quote|Grain flicker nhẹ|
|17|Elegant Black|elegant-black|Sang trọng|#050505/#F8F8F8/#BFA37A|Didot + Helvetica|Minimal dark hero|longform, gallery|Lux fade|
|18|Nature Memory|nature-memory|Tự nhiên|#F0FDF4/#166534/#65A30D|Cardo + Inter|Landscape hero|map, nature gallery|Leaf parallax|
|19|Cozy Home|cozy-home|Thân mật|#FFF7ED/#7C2D12/#A16207|M PLUS Rounded + Lora|Warm cover|family sections|Soft zoom|
|20|Modern Portfolio Story|modern-portfolio-story|Chuyên nghiệp|#F9FAFB/#111827/#4F46E5|Sora + Inter|Statement hero|milestone, media mix|Clean transitions|
|21|Monochrome Journal|monochrome-journal|Nội tâm|#111/#EEE/#999|IBM Plex Serif + Inter|Monotone hero|text-heavy, quote|Minimal motion|
|22|Neon Night Memory|neon-night-memory|Đô thị|#0A0A1A/#22D3EE/#E879F9|Orbitron + Inter|Neon glow hero|video, gallery|Glow hover|
|23|Sunset Letters|sunset-letters|Hoài niệm|#FFF5E1/#FB923C/#7C2D12|Crimson Text + Nunito|Sunset gradient hero|letter, image_text|Gradient wash|
|24|Ocean Voyage|ocean-voyage|Biển cả|#ECFEFF/#0E7490/#155E75|Spectral + Inter|Wave hero|map, journey timeline|Wave divider motion|
|25|Urban Storyboard|urban-storyboard|Năng động|#F3F4F6/#111827/#EF4444|Archivo + Inter|Asymmetric hero|bento, reel video|Snap scroll|
|26|Childhood Memories|childhood-memories|Ngây thơ|#FFFBEB/#FDE68A/#A16207|Baloo 2 + Nunito|Illustrative hero|stickers, polaroid|Bounce nhẹ|

## E. 80+ Section types (tóm tắt triển khai)

### Nhóm 1 Text/Blog (20)
heading, rich_text, paragraph, two_column_text, quote, pull_quote, letter, poem, chapter_intro, story_chapter, highlight_note, memory_caption, handwritten_note, checklist, qna, reflection, timeline_text_block, longform_blog, article_lead, closing_thoughts.

### Nhóm 2 Image (20)
single_image, full_width_image, image_with_caption, image_left_text_right, text_left_image_right, split_screen_image, bg_image_overlay_text, before_after_image, polaroid_image, vintage_frame_image, rounded_image_card, image_stack, floating_image, image_collage, bento_image_block, fullscreen_image, parallax_image, magazine_image_spread, handwritten_caption_image, image_pair.

### Nhóm 3 Gallery (20)
grid_gallery, masonry_gallery, bento_gallery, carousel_gallery, slider_gallery, horizontal_scroll_gallery, lightbox_gallery, story_gallery, album_gallery, film_strip_gallery, polaroid_wall_gallery, magazine_spread_gallery, before_after_gallery, moodboard_gallery, circular_gallery, stacked_gallery, timeline_gallery, featured_photo_gallery, random_memory_gallery, categorized_gallery.

### Nhóm 4 Video (15)
youtube_embed, vimeo_embed, local_video, video_with_caption, video_background_hero, video_text_split, video_playlist, short_clip, cinematic_video_block, reel_style_video, fullscreen_video, video_gallery, before_after_video, video_quote, event_recap_video.

### Nhóm 5 Timeline (15)
vertical_timeline, horizontal_timeline, year_timeline, month_timeline, day_timeline, journey_timeline, milestone_timeline, timeline_image_cards, timeline_with_map, memory_log, on_this_day, life_chapter_timeline, event_schedule_timeline, before_during_after_timeline, animated_timeline.

### Nhóm 6 Mixed Media (15)
image_quote, gallery_story, video_paragraph, map_image_note, audio_image, stats_images, moodboard, memory_card, event_summary, chapter_cover, text_gallery_split, audio_transcript, people_moment, location_story, weather_memory.

### Nhóm 7 Metadata (15)
date_memory, location_map, people_involved, mood_badge, category_tags, weather_info, place_card, memory_stats, trip_summary, event_details, camera_info, music_of_the_day, related_memories, memory_index, author_note.

### Nhóm 8 Decorative (15)
decorative_divider, wave_divider, sticker_block, tape_effect, paper_note, scrapbook_layer, background_pattern, gradient_section, quote_overlay, floating_decoration, section_spacer, title_divider, icon_row, hand_drawn_line, memory_stamp.

### Nhóm 9 Interactive (15)
expandable_story, accordion_memories, tabs_section, before_after_slider, image_hotspots, interactive_map, audio_player, slideshow_controls, reaction_buttons, password_protected_section, hidden_memory_reveal, scroll_story_section, parallax_storytelling, flip_cards, hover_reveal_gallery.

**Mẫu cấu trúc chung mỗi section type**
- Fields: `title, subtitle, variant, data, style, settings, sort_order, is_visible`.
- Data JSON ví dụ: `{ "body": "...", "media_ids": [1,2], "items": [] }`
- Style JSON ví dụ: `{ "bg": "#fff", "text": "#111", "padding": "py-16" }`
- Variants: mỗi type 3-8 variants.

## F. Database schema chi tiết

Bảng chính: users, posts, templates, section_types, post_sections, media, categories, tags, post_tag, post_media, settings, template_presets, section_presets.

Trọng tâm:
- `posts.status`: draft|published|archived.
- `posts.visibility`: private|public|unlisted.
- `posts.is_featured`: boolean độc lập.
- `post_sections.data/style/settings`: JSON.
- `templates.design_tokens/layout_config`: JSON.

Index đề xuất:
- posts: `(status, visibility, published_at)`, `slug unique`, `(template_id)`, `(category_id)`, `(memory_date)`, fulltext `(title, excerpt, content)`.
- post_sections: `(post_id, sort_order)`, `(type, variant)`, `(is_visible)`.
- templates: `slug unique`, `(is_active, sort_order)`.
- section_types: `slug unique`, `(category, is_active)`.
- media: `(type)`, `(user_id)`, `(created_at)`.

Soft delete:
- Bật cho posts, media (khuyên dùng), có thể thêm categories.

## G. Models & relationships

- User: hasMany(Post, Media)
- Post: belongsTo(User, Template, Category, coverMedia, ogMedia), hasMany(PostSection), belongsToMany(Tag), belongsToMany(Media)->withPivot(role,sort_order,metadata)
- Template: hasMany(Post), belongsTo(previewMedia), hasMany(TemplatePreset)
- SectionType: hasMany(PostSection), hasMany(SectionPreset)
- PostSection: belongsTo(Post), belongsTo(SectionType)
- Category: hasMany(Post)
- Tag: belongsToMany(Post)

Scopes Post:
- published(), visibleToPublic(), featured(), draft(), private(), byTemplate(), byCategory(), byTag(), search().

Policy Post@view:
1) owner/admin => true
2) status != published => false (trừ owner)
3) visibility=public => true
4) visibility=unlisted => require valid token/signed URL
5) visibility=private => false

## H-I. Admin panel + Flow builder

Khuyến nghị chính: **Filament Admin + custom Livewire Post Builder**.

Resources:
- PostResource
- TemplateResource
- SectionTypeResource
- MediaResource
- CategoryResource
- TagResource
- SettingResource

Custom pages:
- `PostBuilderPage` (wizard 5 bước)
- `TemplatePreviewPage`
- `SectionPlaygroundPage`

Flow 5 bước đúng yêu cầu:
1. Basic info
2. Select template
3. Build sections (drag/drop, duplicate, hide/show)
4. SEO & visibility
5. Preview & publish

## J-K. Frontend pages + Design directions

Pages:
- Home, Memories listing, Post detail, Gallery, Timeline, Category, Tag, Search, About, Featured, Archive, Unlisted, Password gate.

5 hướng design:
1) Cinematic Dark
2) Soft Pastel Diary
3) Modern Bento Gallery
4) Vintage Scrapbook
5) Editorial Magazine

## L. Rendering logic

Services:
- `TemplateResolver`: map template slug -> wrapper view + tokens
- `SectionRenderer`: resolve variant view -> type view -> unknown fallback

Fallback strategy:
1. `frontend.sections.variants.{type}.{variant}`
2. `frontend.sections.{type}`
3. `frontend.sections.unknown-section`

Sanitize:
- HTMLPurifier/mewebstudio/purifier cho rich text.
- Whitelist tags + safe iframe list cho video embed.

Cache:
- Cache full rendered post payload cho public posts (tagged cache by post id).

## M. Routes

Frontend:
- `/` name `home`
- `/memories` `memories.index`
- `/memories/{slug}` `memories.show`
- `/gallery` `gallery.index`
- `/timeline` `timeline.index`
- `/categories/{slug}` `categories.show`
- `/tags/{slug}` `tags.show`
- `/search` `search.index`
- `/about` `about`
- `/archive` `archive.index`
- `/featured` `featured.index`
- `/u/{token}` `memories.unlisted`

Admin Filament:
- prefix `/admin`, middleware `auth`, `verified`, policy gate.

## N. Laravel structure

- `app/Enums`: PostStatus, PostVisibility, MemoryDatePrecision
- `app/Services/Rendering`: TemplateResolver, SectionRenderer, TokenMerger
- `app/Services/Builder`: SectionValidationService, SectionDuplicator
- `app/Http/Requests/Admin`: StorePostRequest, UpdatePostRequest, StoreSectionRequest
- `resources/views/frontend/templates`
- `resources/views/frontend/sections/variants/{type}`

## O. Tech stack

MVP:
- Laravel 12, PHP 8.3, MySQL 8
- Filament v3
- Tailwind + Alpine
- Swiper.js + GLightbox
- Spatie Media Library (hoặc custom media table nếu muốn kiểm soát)

Phase sau:
- Motion One/GSAP
- ffmpeg + queue pipeline
- Laravel Scout nếu cần search mạnh

## P. Validation strategy

- Base validation bằng FormRequest.
- Dynamic JSON validation theo section type bằng custom rule `SectionPayloadMatchesSchema`.
- `default_data_schema` dùng JSON Schema style (required/properties/type).

## Q. Example JSON

```json
{
  "template": {
    "slug": "cinematic-memory",
    "design_tokens": {
      "colors": {"bg":"#0B0B0F","text":"#EAEAEA","accent":"#D4AF37"},
      "typography": {"heading":"Playfair Display","body":"Inter"},
      "radius": {"card":"20px"},
      "spacing": {"section":"py-20"}
    },
    "layout_config": {"hero":"full_screen_overlay","section_container":"max-w-6xl"},
    "supported_section_types": ["hero_image","rich_text","gallery_slider","quote","timeline"]
  }
}
```

## R. Pseudo-code / code mẫu

```php
// SectionRenderer::render(PostSection $section, Template $template)
$type = Str::kebab($section->type);
$variant = Str::kebab($section->variant ?? '');
$candidate = "frontend.sections.variants.{$type}.{$variant}";
if (View::exists($candidate)) return view($candidate, $payload);
$fallback = "frontend.sections.{$type}";
if (View::exists($fallback)) return view($fallback, $payload);
return view('frontend.sections.unknown-section', $payload);
```

```blade
@foreach($post->sections->where('is_visible', true)->sortBy('sort_order') as $section)
  {!! app(\App\Services\Rendering\SectionRenderer::class)->render($section, $post->template) !!}
@endforeach
```

## S-T. Roadmap + MVP

Phase 1 (MVP): auth + filament + post/template/section types CRUD + 10 section types + 3 templates + post detail/home/memories/gallery.

Lý do: tối ưu time-to-value, nhanh có sản phẩm đẹp để dùng thật, tránh over-engineering.

## U. Performance / SEO / Security / Privacy

- Eager load: `Post::with(['template','sections.sectionType','coverMedia','tags'])`
- Cache query công khai.
- SEO meta đầy đủ + OG + sitemap.
- Policy chặt cho private/unlisted.
- Không index private/unlisted vào listing/search.
- Media private đi qua signed route/temporary URL.

## V. Rủi ro kỹ thuật

1. Builder quá phức tạp sớm -> bắt đầu từ 10 section types + schema đơn giản.
2. JSON không đồng nhất -> ép schema validation.
3. N+1 do media/gallery -> eager load + select fields.
4. Theme lệch giữa templates -> design token contract cố định.

## W. Kết luận

Hướng tốt nhất: xây lõi **Template + Section Builder** nhỏ gọn nhưng chuẩn hóa schema ngay từ đầu; ưu tiên Filament + Livewire cho tốc độ; đầu tư mạnh cho 3 template đầu và 10 section types chất lượng cao để tạo “wow effect” sớm, sau đó mở rộng theo phase.
