<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Tag extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'name',
        'slug',
    ];

    // Relationships
    public function articles()
    {
        return $this->belongsToMany(Article::class);
    }

    public function publishedArticles()
    {
        return $this->belongsToMany(Article::class)->published();
    }

    // Accessors
    public function getArticleCountAttribute()
    {
        return $this->publishedArticles()->count();
    }

    // Methods
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
