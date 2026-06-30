<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $appends = ['primary_image_url', 'image_url'];

    protected $fillable = [
        'category_id', 'name', 'description',
        'price', 'stock', 'image', 'status',
    ];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Single image URL accessor
    public function getPrimaryImageUrlAttribute(): string
    {
        if (!$this->image) {
            return 'https://placehold.co/400x300/f1f5f9/94a3b8?text=No+Image';
        }
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        return asset('storage/' . $this->image);
    }

    // Alias used in admin views
    public function getImageUrlAttribute(): string
    {
        return $this->primary_image_url;
    }
}
