<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductController extends Controller
{
   

    public function new_arrivals()
    {
        $products = Product::with('inventory')
            ->latest()
            ->take(4)
            ->get();

        return response()->json([
            'status' => 'success',
            'new_arrivals' => $products
        ]);
    }

    function all_product(){
        $products = Product::with('inventory')->latest()->get();

       return response()->json([
            'status' => 'success',
            'products' => $products
        ]);

    }

    public function product_details($slug)
    {
        $product_info = Product::with([
            'productGallery',
            'inventory.color',
            'inventory.size',
        ])->where('slug', $slug)->firstOrFail();

        $set_tag = explode(',', $product_info->tags_id);
        $tags = Tag::whereIn('id', $set_tag)->get();

        $related_products = Product::with('inventory')->where('category_id', $product_info->category_id)->where('id', '!=', $product_info->id)->get();




        return response()->json([
            'status' => 'success',
            'product_info' => $product_info,
            'tags' => $tags,
            'related_products' => $related_products,
        ]);
    }

}
