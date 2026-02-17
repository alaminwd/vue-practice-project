<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Inventory extends Model
{
    protected $fillable = [
        'product_id',
        'color_id',
        'size_id',
        'price',
        'discount_type',
        'discount',
        'final_price',
        'quantity',
    ];

    protected $appends = [
        'discount_label',
        'stock_status',
        'has_discount'
    ];

    public function getHasDiscountAttribute()
    {
        return $this->discount > 0;
    }

    public function getDiscountLabelAttribute()
    {
        if ($this->discount <= 0) {
            return null;
        }

        return $this->discount_type === 'percentage'
            ? $this->discount . '%'
            : 'TK ' . $this->discount;
    }

    public function getStockStatusAttribute()
    {
        return $this->quantity > 0 ? 'In Stock' : 'Out of Stock';
    }

    // relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function color()
    {
        return $this->belongsTo(Color::class);
    }

    public function size()
    {
        return $this->belongsTo(Size::class);
    }
}
