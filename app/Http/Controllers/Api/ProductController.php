<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\GetAllProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index(Request $request)
    {
        $products = Product::query();
        $page = $request->query('page', 1);
        $limit = $request->query('limit', 10);


        if ($request->has('sort_by_price')) {
            switch ($request->query('sort_by_price')) {
                case 'asc':
                    $products = $products->orderBy('price', 'asc');
                    break;
                case 'desc':
                    $products = $products->orderBy('price', 'desc');
                    break;
            }
        }

        // $products = $products->paginate($limit, ['*'], 'page', $page);
        $products = $products->simplePaginate($limit, ['*'], 'page', $page);



        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $products
        ]);
    }

    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $product
        ]);
    }

    public function store(StoreProductRequest $request)
    {

        $product = new Product();
        $product->name = $request["name"];
        $product->price = $request["price"];
        $product->stock = $request["stock"];
        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    public function update(UpdateProductRequest $request, $id)
    {

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product
        ], 200);
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        $product->delete();
        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    }
}
