<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Inventory;
use Illuminate\Http\Request;

class CartController extends Controller
{
   
public function add_cart(Request $request)
{
        $request->validate([
            'customer_id' => 'required',
            'product_id'  => 'required',
            'color_id'    => 'required',
            'size_id'     => 'required',
            'quantity'    => 'required|min:1',
        ]);

        // inventory খুঁজে বের করা
        $inventory = Inventory::where('product_id', $request->product_id)
            ->where('color_id', $request->color_id)
            ->where('size_id', $request->size_id)
            ->first();

        if (!$inventory) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid product variation'
            ], 404);
        }
        $cartItem = Cart::where('customer_id', $request->customer_id)
            ->where('product_id', $request->product_id)
            ->where('color_id', $request->color_id)
            ->where('size_id', $request->size_id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            
            Cart::create([
                'customer_id' => $request->customer_id,
                'product_id'  => $request->product_id,
                'color_id'    => $request->color_id,
                'size_id'     => $request->size_id,
                'quantity'    => $request->quantity,
                'price'       => $inventory->final_price,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'success' => 'Product added to cart successfully'
        ]);
    }

    function cart($id){
        $carts = Cart::with('product')->where('customer_id', $id)->get();

        $carts->each(function($cart){
            $cart->inventory = $cart->inventory;
        });

        return response()->json([
            'carts'=>$carts
        ]);
    }

   public function update_cart(Request $request)
{
    $carts = $request->carts;

    foreach ($carts as $cart) {
        Cart::where('id', $cart['id'])->update([
            'quantity' => $cart['quantity']
        ]);
    }

    return response()->json([
        'success' => 'Cart updated successfully!'
    ]);
}

}
