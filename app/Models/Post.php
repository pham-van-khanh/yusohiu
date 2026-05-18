<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Enums\PostVisibility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'template_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'cover_media_id',
        'status',
        'visibility',
        'password',
        'published_at',
        'memory_date',
        'memory_date_precision',
        'location_name',
        'location_lat',
        'location_lng',
        'mood',
        'is_featured',
        'sort_order',
        'seo_title',
        'seo_description',
        'og_media_id',
        'settings',
        'unlisted_token',
    ];

    protected $casts = [
        'status' => PostStatus::class,
        'visibility' => PostVisibility::class,
        'published_at' => 'datetime',
        'memory_date' => 'date',
        'is_featured' => 'boolean',
        'settings' => 'array',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function template(): BelongsTo { return $this->belongsTo(Template::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function coverMedia(): BelongsTo { return $this->belongsTo(Media::class, 'cover_media_id'); }
    public function ogMedia(): BelongsTo { return $this->belongsTo(Media::class, 'og_media_id'); }
    public function sections(): HasMany { return $this->hasMany(PostSection::class)->orderBy('sort_order'); }
    public function tags(): BelongsToMany { return $this->belongsToMany(Tag::class); }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PostStatus::Published)->whereNotNull('published_at');
    }

    public function scopeVisibleToPublic(Builder $query): Builder
    {
        return $query->published()->where('visibility', PostVisibility::Public);
    }

    public function scopeFeatured(Builder $query): Builder { return $query->where('is_featured', true); }
    public function scopeDraft(Builder $query): Builder { return $query->where('status', PostStatus::Draft); }
    public function scopePrivate(Builder $query): Builder { return $query->where('visibility', PostVisibility::Private); }

    public function scopeByTemplate(Builder $query, int|string|null $templateId): Builder
    {
        return $templateId ? $query->where('template_id', $templateId) : $query;
    }

    public function scopeByCategory(Builder $query, int|string|null $categoryId): Builder
    {
        return $categoryId ? $query->where('category_id', $categoryId) : $query;
    }

    public function scopeByTag(Builder $query, int|string|null $tagId): Builder
    {
        return $tagId ? $query->whereHas('tags', fn (Builder $q) => $q->where('tags.id', $tagId)) : $query;
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (! $keyword) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
                ->orWhere('excerpt', 'like', "%{$keyword}%")
                ->orWhere('content', 'like', "%{$keyword}%");
        });
    }
}
