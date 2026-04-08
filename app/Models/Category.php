<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'slug'])]
class Category extends Model
{
    public static function booted()
    {
        static::saving(function ($category) {
            if ($category->isDirty('name')) {
                $slug = \Illuminate\Support\Str::slug($category->name);
                
                // Keep the slug unique if needed
                $count = static::where('slug', 'like', $slug . '%')
                    ->where('id', '!=', $category->id)
                    ->count();
                
                $category->slug = $count ? "{$slug}-{$count}" : $slug;
            }
        });
    }

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
