<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;    // ← jangan lupa import Category

class Competency extends Model
{
    protected $fillable = ['name', 'weight', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
