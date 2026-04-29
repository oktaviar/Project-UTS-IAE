<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // ambil semua order
    public function index() {
    $orders = Order::all();

    $result = [];

    foreach ($orders as $order) {
        $product = Http::get("http://localhost:8002/api/products/" . $order->product_id);

        $result[] = [
            'order' => $order,
            'product' => $product->json()
        ];
    }

    return response()->json($result);
}

    // buat order + cek user
    public function store(Request $request) {

        // ambil user dari UserService
        $user = Http::get("http://localhost:8000/api/users/" . $request->user_id);

        if (!$user->successful()) {
            return response()->json([
                'message' => 'User tidak ditemukan'
            ], 404);
        }
        
        $product = Http::get("http://localhost:8002/api/products/" . $request->product_id); 
        if (!$product->successful()) {
            return response()->json([
                'message' => 'Product tidak ditemukan'
                ], 404);
}

        $order = Order::create([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id
        ]);

        return response()->json($order);

        $productData = $product->json();
        return response()->json([
            'order' => $order,
            'product' => $productData
            ]);
    }

    // ambil order berdasarkan user
    public function getByUser($user_id) {

    $orders = Order::where('user_id', $user_id)->get();

    // ambil user 
    $user = Http::get("http://localhost:8000/api/users/" . $user_id);

    $result = [];

    foreach ($orders as $order) {

        $product = Http::get("http://localhost:8002/api/products/" . $order->product_id);

        $result[] = [
            'order' => $order,
            'product' => $product->json()
        ];
    }

    return response()->json([
        'user' => $user->json(),
        'orders' => $result
    ]);
}

public function update(Request $request, $id) {
        $order = Order::findOrFail($id);

        $order->update($request->only(['user_id', 'product_id']));

        return response()->json($order);
    }

    public function destroy($id) {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json(['message' => 'Order deleted']);
    }

}