<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Book extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'author',
        'publisher',
        'isbn',
        'pages',
        'cover',
        'description',
        'stock',
        'rating',
        'reviews_count',
        'views',
    ];

    public static function booted()
    {
        static::saving(function ($book) {
            if ($book->isDirty('title')) {
                $slug = \Illuminate\Support\Str::slug($book->title);
                
                // Keep the slug unique if needed (optional but good)
                $count = static::where('slug', 'like', $slug . '%')
                    ->where('id', '!=', $book->id)
                    ->count();
                
                $book->slug = $count ? "{$slug}-{$count}" : $slug;
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
