<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Http\Request;

class SubcategoryController extends Controller
{
   public function subcategories()
{

    $categories = Category::with('subcategories')
        ->withCount('subcategories')
        ->orderByDesc('subcategories_count')
        ->get();

    return view('admin.subcategories.subcategories', compact('categories'));
}



   public function subcategory_store(Request $request)
{

    $request->validate([
        'category_id'       => 'required|exists:categories,id',
        'subcategory_name'  => 'required|string|max:255',
    ]);


    if (
        Subcategory::where('category_id', $request->category_id)
            ->where('subcategory', $request->subcategory_name)
            ->exists()
    ) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Subcategory already exists'
        ], 422);
    }

            $subcategory_image = $request->file('subcategory_image');

            $extension = $subcategory_image->getClientOriginalExtension();
            $file_name = time().'_'.strtolower(str_replace(' ', '_', $request->subcategory_name)).'.'.$extension;

            $path = public_path('uploads/subcategories');
            if (!file_exists($path)) mkdir($path, 0777, true);

            $manager = new ImageManager(new Driver());
            $image = $manager->read($subcategory_image);
            $image->scale(width: 300);
            $image->save($path.'/'.$file_name);


    Subcategory::create([
        'category_id' => $request->category_id,
        'subcategory' => $request->subcategory_name,
        'subcategory_image'=>$file_name,
    ]);

    return response()->json([
        'status'  => 'success',
        'message' => 'Subcategory created successfully'
    ]);
}

public function subcategory_update(Request $request)
{
    $request->validate([
        'subcategory_id'   => 'required|exists:subcategories,id',
        'subcategory_name' => 'required|string|max:255',
        'subcategory_image'=> 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
    ]);

    $subcategory = Subcategory::findOrFail($request->subcategory_id);

    $subcategory->category_id = $request->category_id;
    $subcategory->subcategory = $request->subcategory_name;

    if ($request->hasFile('subcategory_image')) {
        $image = $request->file('subcategory_image');
        $name = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('uploads/subcategories'), $name);

        $subcategory->subcategory_image = $name;
    }

    $subcategory->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Subcategory updated successfully'
    ]);
}



}
