<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class GalleryItem extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['title', 'type', 'category', 'youtube_url', 'is_featured', 'order', 'is_published'];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')->singleFile();
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopePhotos($query)
    {
        return $query->where('type', 'photo');
    }

    public function scopeVideos($query)
    {
        return $query->where('type', 'video');
    }

    public function getYoutubeIdAttribute(): ?string
    {
        if (! $this->youtube_url) {
            return null;
        }
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $this->youtube_url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function getPerformanceYearAttribute(): ?int
    {
        $source = ($this->category ?? '') . ' ' . ($this->title ?? '');
        if (preg_match('/\b(19\d{2}|20\d{2})\b/', $source, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    public function getEventLabelAttribute(): ?string
    {
        if (! $this->category) {
            return null;
        }

        return preg_replace('/^\s*(?:19\d{2}|20\d{2})\s*[•\-–|]\s*/u', '', $this->category) ?: $this->category;
    }
}
