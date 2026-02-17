<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    
protected $guarded = ['id'];

    public function productGallery(){
        return $this->hasMany(ProductGallery::class, 'product_id', 'id');
    }
    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function subcategory(){
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }

    public function inventory(){
        return $this->hasMany(Inventory::class, 'product_id', 'id');
    }

    public function getDefaultInventoryAttribute()
    {
        return $this->inventory->first();
    }
    public function getPreviewUrlAttribute()
{
    return asset('uploads/product/preview/' . $this->preview);
}


}
