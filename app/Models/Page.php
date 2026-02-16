<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'content',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($page) {
            $page->slug = Str::slug($page->title);
        });
    }
}
