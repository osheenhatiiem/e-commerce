<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    // Get all products
    public function index()
    {
        $products = Product::with('category')->get();
        return response()->json(['status' => true, 'data' => $products]);
    }

    // Get single product
    public function show($id)
    {
        $product = Product::with('category')->find($id);
        if (!$product) return response()->json(['status'=>false,'message'=>'Product not found'],404);

        return response()->json(['status'=>true,'data'=>$product]);
    }

    // Create product
    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated());
        return response()->json(['status'=>true,'message'=>'Product created','data'=>$product],201);
    }

    // Update product
    public function update(ProductRequest $request,$id)
    {
        $product = Product::find($id);
        if (!$product) return response()->json(['status'=>false,'message'=>'Product not found'],404);

        $product->update($request->validated());
        return response()->json(['status'=>true,'message'=>'Product updated','data'=>$product]);
    }

    // Delete product
    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) return response()->json(['status'=>false,'message'=>'Product not found'],404);

        $product->delete();
        return response()->json(['status'=>true,'message'=>'Product deleted']);
    }

    // Filter products by category
    public function filterByCategory($categoryId)
    {
        $products = Product::where('category_id',$categoryId)->get();
        return response()->json(['status'=>true,'data'=>$products]);
    }

    // Search products by name
    public function search(Request $request)
    {
        $q = $request->query('q');
        $products = Product::where('name','like',"%$q%")->get();
        return response()->json(['status'=>true,'data'=>$products]);
    }
}
