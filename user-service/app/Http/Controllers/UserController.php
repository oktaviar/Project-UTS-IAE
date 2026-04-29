<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // ambil semua user
    public function index() {
        return response()->json(User::all());
    }

    // ambil 1 user
    public function show($id) {
        return response()->json(User::findOrFail($id));
    }

    // ambil order dari OrderService
    public function getOrders($id) {
        $orders = Http::get("http://localhost:8001/api/orders/user/$id");

        return response()->json([
            'user' => User::find($id),
            'orders' => $orders->json()
        ]);
    }

    public function store(Request $request) {
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password)
    ]);

    return response()->json($user);
    }

    public function update(Request $request, $id){
    $user = User::findOrFail($id);

    $data = $request->only(['name', 'email']);

    if ($request->filled('password')) {
        $data['password'] = bcrypt($request->password);
    }

    $user->update($data);

    return response()->json($user);
    }

    public function destroy($id) {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'User deleted']);
    }
}