<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;
use App\Models\Category;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    function categories(){
        $categories = Category::latest()->paginate(20);
        return view('admin.categories.categories',[
            'categories'=>$categories,
        ]);
    }

    
    public function categories_store(Request $request)
        {
            $request->validate([
                'category_name'  => 'required|string|max:250|unique:categories,category_name',
                'category_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:50',
            ]);

            $category_image = $request->file('category_image');

            $extension = $category_image->getClientOriginalExtension();
            $file_name = time().'_'.strtolower(str_replace(' ', '_', $request->category_name)).'.'.$extension;

            $path = public_path('uploads/categories');
            if (!file_exists($path)) mkdir($path, 0777, true);

            $manager = new ImageManager(new Driver());
            $image = $manager->read($category_image);
            $image->scale(width: 300);
            $image->save($path.'/'.$file_name);

            Category::create([
                'category_name'  => $request->category_name,
                'category_image' => $file_name,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Category created successfully',
            ]);
        }

        public function update(Request $request){
           $request->validate([
                'id'    => 'required|exists:categories,id',
                'name'  => 'required|string|max:255|unique:categories,category_name,' . $request->id,
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:50', // 2 MB
            ], [
                'name.unique' => 'This category name already exists.',
                'image.max'   => 'Image size must not exceed 50 KB.',
            ]);

            $category = Category::findOrFail($request->id);

            // Update name always
            $category->category_name = $request->name;

           
    if ($request->hasFile('image')) {

        $path = public_path('uploads/categories');

        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        // Delete old image
        if ($category->category_image && File::exists($path.'/'.$category->category_image)) {
            File::delete($path.'/'.$category->category_image);
        }

        $image = $request->file('image');
        $fileName = time().'_'.$image->getClientOriginalName();
        $image->move($path, $fileName);

        $category->category_image = $fileName;
    }

    $category->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Category updated successfully'
    ]);
}


}
