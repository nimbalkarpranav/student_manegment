<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;

class CartController extends Controller
{
    // ADD TO CART
public function addToCart(Request $request)
{
    try {
        $request->validate([
            'course_id' => 'required|integer'
        ]);

        $user = auth()->user();

        $exists = Cart::where('user_id', $user->id)
                      ->where('course_id', $request->course_id)
                      ->first();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Already added to cart'
            ]);
        }

        $cart = Cart::create([
            'user_id' => $user->id,
            'course_id' => $request->course_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Added to cart successfully',
            'cart' => $cart
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}



    // GET CART LIST
    public function cartList(Request $request)
    {
        $user = auth()->user();

        $cart = Cart::where('user_id', $user->id)
                     ->with('course')    
                     ->get();

        return response()->json([
            'success' => true,
            'cart' => $cart
        ]);
    }


    // REMOVE CART ITEM
    public function removeFromCart(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|integer'
        ]);

        Cart::where('id', $request->cart_id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Removed from cart'
        ]);
    }
}
