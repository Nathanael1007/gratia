<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class OrgMember extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['parent_id', 'name', 'position', 'order', 'is_published'];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(OrgMember::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(OrgMember::class, 'parent_id')
            ->where('is_published', true)
            ->orderBy('order')
            ->with('children');
    }

    public function allChildren(): HasMany
    {
        return $this->hasMany(OrgMember::class, 'parent_id')
            ->orderBy('order')
            ->with('allChildren');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')->singleFile();
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }
}

