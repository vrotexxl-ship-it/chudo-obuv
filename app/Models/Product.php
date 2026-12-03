<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'manufacturer', 'image', 'description', 'composition', 'price'];

    public function category() { return $this->belongsTo(Category::class); }
    public function stockItems() { return $this->hasMany(StockItem::class); }

    public function totalQuantity(): int
    {
        return (int) $this->stockItems()->sum('quantity');
    }

    // Тот самый метод для проверки остатка
    public function isLowStock(): bool
    {
        return $this->totalQuantity() <= 3;
    }
}