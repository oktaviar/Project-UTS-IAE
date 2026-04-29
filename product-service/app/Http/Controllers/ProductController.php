<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        return response()->json(Product::all());
    }

    public function show($id) {
        return response()->json(Product::findOrFail($id));
    }
    
    public function store(Request $request) {
    $product = Product::create([
        'name' => $request->name,
        'price' => $request->price
    ]);

    return response()->json($product);
    }

     public function update(Request $request, $id) {
        $product = Product::findOrFail($id);

        $product->update($request->only(['name', 'price']));

        return response()->json($product);
    }

    public function destroy($id) {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Product deleted']);
    }
}