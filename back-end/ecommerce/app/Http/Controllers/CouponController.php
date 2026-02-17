<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{

    function coupon(){
        $get_coupon = Coupon::all();
        return view('admin.coupon.coupon',[
            'get_coupon'=>$get_coupon
        ]);
    }

    public function store(Request $request)
{
    $request->validate([
        'coupon_name' => 'required|string|unique:coupons,code',
        'discount'    => 'required|numeric',
        'coupon_type' => 'required|in:percent,fixed',
        'status'      => 'required|boolean',
        'expire_date' => 'nullable|date',
    ]);

    Coupon::create([
        'code'        => $request->coupon_name,
        'discount'    => $request->discount,
        'type'        => $request->coupon_type,
        'status'      => $request->status,
        'expire_date' => $request->expire_date,
    ]);

    return response()->json([
        'status'  => 'success',
        'message' => 'Coupon added successfully!',
    ]);
}

}
