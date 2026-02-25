<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request)
    {
        $quantity = $request->quantity;
        $product_id = $request->product_id;

        $product = Product::find($product_id);

        if (!$product || $product->stock < $quantity ) {
            return response()->json(['error' => 'Product not available or out of stock'], 422);
        }

        $total_price = $product->price * $quantity;

        $order = new Order();
        $order->product_id = $product_id;
        $order->quantity = $quantity;
        $order->total_price = (int)$total_price;
        $order->save();

        $product->stock -= $quantity;
        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Order created successfully',
            'data' => $order
        ], 201);
    }
}
