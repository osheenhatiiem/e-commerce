<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Http\Requests\CartRequest;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Add product to cart
    public function store(CartRequest $request)
    {
        $cart = Cart::updateOrCreate(
            ['user_id'=>auth()->id(),'product_id'=>$request->product_id],
            ['quantity'=>$request->quantity]
        );
        return response()->json(['status'=>true,'message'=>'Added to cart','data'=>$cart],201);
    }

    // Show cart items
    public function index()
    {
        $items = Cart::with('product')->where('user_id',auth()->id())->get();
        return response()->json(['status'=>true,'data'=>$items]);
    }

    // Delete cart item
    public function destroy($id)
    {
        $cartItem = Cart::where('id', $id)->where('user_id', auth()->id())->first();

        if (!$cartItem) {
            return response()->json(['status'=>false,'message'=>'Item not found in cart'],404);
        }

        $cartItem->delete();

        return response()->json(['status'=>true,'message'=>'Item removed from cart']);
    }
}
