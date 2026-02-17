<?php

namespace App\Http\Controllers;

use App\Models\Color;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    function inventory(){
        $colors = Color::all();
        $sizes = Size::all();
        return view('admin.inventory.inventory',[
            'colors'=>$colors,
            'sizes'=>$sizes,
        ]);
    }

    function color_store(Request $request){
            $request->validate([
                'color_name' => 'required|string|max:255',
                'color_code' => 'nullable|string|max:50',
            ]);

            Color::create([
                'color_name' => $request->color_name,
                'color_code' => $request->color_code,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Color added successfully!',
            ]);

    }

    function size_store(Request $request){
        $request->validate([
            'size_name'=> 'required|string|max:50',
        ]); 

        Size::create([
            'size_name'=>$request->size_name
        ]);

        return response()->json([
                'status' => 'success',
                'message' => 'Size added successfully!',
            ]);
    }

    function product_inventory($id)
{
    $colors = Color::all();
    $sizes  = Size::all();
    $products = Product::findOrFail($id);

    $inventories = Inventory::with(['product','color','size'])
                    ->where('product_id', $id)
                    ->latest()
                    ->get();

    return view('admin.inventory.product_inventory', [
        'products'    => $products,
        'colors'      => $colors,
        'sizes'       => $sizes,
        'inventories' => $inventories,
    ]);
}

    public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required',
        'price'      => 'required|numeric',
        'quantity'   => 'required|integer|min:0',
    ]);

    $price = $request->price;
    $discount = $request->discount ?? 0;

    if ($request->discount_type === 'percentage') {
        $finalPrice = $price - ($price * $discount / 100);
    } elseif ($request->discount_type === 'fixed') {
        $finalPrice = $price - $discount;
    } else {
        $finalPrice = $price;
    }

   $inventory = Inventory::where('product_id', $request->product_id)
    ->where('color_id', $request->color_id)
    ->where('size_id', $request->size_id)
    ->where('price', $price) // include price
    ->where('discount', $discount) // include discount
    ->where('discount_type', $request->discount_type)
    ->first();

if($inventory){
    // If exists, increment quantity
    $inventory->increment('quantity', $request->quantity);
} else {
    // If not exists, create new row
    Inventory::create([
        'product_id'    => $request->product_id,
        'color_id'      => $request->color_id,
        'size_id'       => $request->size_id,
        'price'         => $price,
        'discount_type' => $request->discount_type,
        'discount'      => $discount,
        'final_price'   => max($finalPrice, 0),
        'quantity'      => $request->quantity,
    ]);
}

    return back()->with('success', 'Inventory added successfully!');
}

}
