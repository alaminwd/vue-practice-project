<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGallery;
use App\Models\Subcategory;
use App\Models\Tag;
use Illuminate\Http\Request;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Str;

class ProductController extends Controller
{

    function add_tag(Request $request){
        $request->validate([
            'tag_name'  => 'required|string|max:250',
        ]);

            Tag::create([
                'tag_name'=> $request->tag_name,
            ]);

             return response()->json([
                'status'  => 'success',
                'message' => 'Tag created successfully',
            ]);

    }

    function product(){
     $products = Product::orderBy('sku', 'desc')->paginate(50);

        $tags = Tag::all();
        $categories = Category::all();
        $subcategories = Subcategory::all();
        return  view('admin.product.product',[
            'tags'=>$tags,
            'categories'=>$categories,
            'subcategories'=>$subcategories,
            'products'=>$products,
        ]);
    }

    public function getSubcategory(Request $request)
    {
        $str = '<option value="">-- Select Sub Category --</option>';
            $subcategories = Subcategory::where('category_id', $request->category_id)->get();

            foreach ($subcategories as $subcategory) {
                $str .= '<option value="' . $subcategory->id . '">' . $subcategory->subcategory . '</option>';
            }

            echo $str;
    }

    private function generateSKU($productName)
{
    $base = strtoupper(substr(str_replace(' ', '', $productName), 0, 5));

    $random = rand(1000, 9999);

    return $base . '-' . $random;
}
    public function product_store(Request $request)
{
    $request->validate([
        'category_id' => 'required|integer|exists:categories,id',
        'subcategory_id' => 'required|integer|exists:subcategories,id',
        'product_name' => 'required|string|max:250',
        'tag_id' => 'required|array',
        'tag_id.*' => 'integer|exists:tags,id',
        'short_desp' => 'required|string|max:250',
        'long_desp' => 'required|string',
        'preview' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        'gallery' => 'required|array',
        'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    
    $sku = $this->generateSKU($request->product_name);
    $slug = Str::slug($request->product_name) . '-' . rand(200000, 1000000);

    $previewName = uniqid() . '.' . $request->preview->extension();
    $manager = new ImageManager(new Driver());
    $manager->read($request->preview)->save(public_path('uploads/product/preview/'.$previewName));

    $product = Product::create([
        'sku' =>$sku,
        'category_id' => $request->category_id,
        'subcategory_id' => $request->subcategory_id,
        'tags_id' => implode(',', $request->tag_id),
        'product_name' => $request->product_name,
        'slug' => $slug,
        'short_desp' => $request->short_desp,
        'long_desp' => $request->long_desp,
        'preview' => $previewName,
    ]);


    foreach($request->gallery as $gallery){
        $fileName = uniqid().'.'.$gallery->extension();
        $manager->read($gallery)->save(public_path('uploads/product/gallery/'.$fileName));

        ProductGallery::create([
            'product_id' => $product->id,
            'gallery' => 'uploads/product/gallery/'.$fileName,
        ]);
    }
    
    return response()->json([
        'status' => 'success',
        'message' => 'Product added successfully!'
    ]);
}



}
