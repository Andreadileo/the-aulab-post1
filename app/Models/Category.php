<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    // Relazione: una categoria ha molti post
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Genera automaticamente lo slug se manca
    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
    
    // app/Models/Category.php
    public function getRouteKeyName(): string { return 'slug'; }

}