<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    protected $fillable = ['value'];

    public function stockItems() { return $this->hasMany(StockItem::class); }
}