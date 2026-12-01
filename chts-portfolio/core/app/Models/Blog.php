<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $casts = [
        'tags'          => 'object',
        'meta_keywords' => 'object',
        'published_at'  => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            get: fn () => $this->badgeData(),
        );
    }

    public function badgeData()
    {
        if ($this->status == Status::BLOG_DRAFT) {
            return '<span class="badge bg-label-secondary">' . trans('Draft') . '</span>';
        }

        if ($this->published_at && $this->published_at->isFuture()) {
            return '<span class="badge bg-label-info">' . trans('Scheduled') . '</span>';
        }

        return '<span class="badge bg-label-success">' . trans('Published') . '</span>';
    }

    public function imageUrl(): Attribute
    {
        return new Attribute(
            get: fn () => getImage(getFilePath('blog') . '/' . $this->image, getFileSize('blog')),
        );
    }

    public function readTime(): Attribute
    {
        return new Attribute(
            get: fn () => max(1, (int) ceil(str_word_count(strip_tags((string) $this->description)) / 200)),
        );
    }

    public function scopePublished($query)
    {
        return $query->where('status', Status::BLOG_PUBLISHED)->where('published_at', '<=', now());
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', Status::YES);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', Status::BLOG_DRAFT);
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', Status::BLOG_PUBLISHED)->where('published_at', '>', now());
    }
}
