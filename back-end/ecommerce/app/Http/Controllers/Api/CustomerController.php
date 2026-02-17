<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class CustomerController extends Controller
{
    function customer_registation(Request $request  ){

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:customers,email',
            'password' => 'required|min:6',
        ]);

            $customer = Customer::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Customer registered successfully',
            'data'    => $customer,
        ], 201);
    }   

   public function customer_login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if (! $customer || ! Hash::check($request->password, $customer->password)) {
            return response()->json([
                'message' => 'Invalid email or password',
            ], 401);
        }

        $token = $customer->createToken('customer_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => $customer
        ], 200);
    }


    function customer_logout(Request $request){
        if($request->user()){
            $request->user()->token()->delete();

            return response()->json([
                'message'=>'Logout Done !',
            ]);
        }
        else{
              return response()->json([
                'message'=>'You already Logout !',
            ]);
        }

    }

}
