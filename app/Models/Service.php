<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'image_url',
        'category_id',
        'meta_title',
        'meta_description',
    ];
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($service) {
            $service->slug = Str::slug($service->title);
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
