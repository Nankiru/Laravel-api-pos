<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
// use Validator;

class ProductController extends Controller
{
    public function index()
    {
        // $products = Product::where('name', 'like', '%1%')->get();
        // $products = Product::where('stock', '>', 1)->get();
        $products = Product::all();
        $count = Product::where('status', 1)->where('stock', '>', 1)->count();
        if ($products->isEmpty()) {
            return response()->json([
                'message' => 'No products found',
                'status' => 404,

            ], 404);
        }
        return response()->json([
            'data' => $products,
            'status' => 200,
            'count' => $count . " data"
        ], 200);
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return response()->json([
            'data' => $product,
            'status' => 200,
        ], 200);

        if (!$product) {
            return response()->json([
                'message' => 'No products found',
                'status' => 404
            ], 404);
        }
    }

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'cost_price' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'nullable|in:available,unavailable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $validator->messages(),
                'status' => 422
            ], 422);
        } else {
            $product = new Product();
            $product->category_id = $request->category_id;
            $product->name = $request->name;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->cost_price = $request->cost_price ?? 0.00;
            $product->stock = $request->stock ?? 0;
            // Just save image filename, assuming it exists in 'uploads/products'
            if ($request->hasFile('image')) {
                // Get uploaded file
                $image = $request->file('image');
                // Use original filename (ex: java.png)
                $imageName = $image->getClientOriginalName();
                // Save file to public/uploads/products
                $image->move(public_path('uploads/products'), $imageName);
                // Save only file name into database
                $product->image = $imageName;
            } elseif ($request->image) {
                // If image is provided as a string (filename)
                $product->image = $request->image;
            } else {
                $product->image = null;
            }

            $product->status = $request->status ?? 'available';
            $product->save();

            $data = [
                'message' => 'Product created successfully',
                'status' => 200,
            ];
            return response()->json($data);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'cost_price' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'image' => 'nullable|string',
            'status' => 'required|in:available,unavailable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $validator->messages(),
                'status' => 422
            ], 422);
        } else {
            $product = Product::findOrFail($id);

            $product->category_id = $request->category_id;
            $product->name = $request->name;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->cost_price = $request->cost_price ?? 0.00;
            $product->stock = $request->stock ?? 0;
            // Just save image filename, assuming it exists in 'uploads/products'
            if ($request->image) {
                $product->image = 'uploads/products/' . $request->image;
            } else {
                $product->image = null;
            }
            $product->status = $request->status;

            $product->save();

            $data = [
                'message' => 'Product updated successfully',
                'status' => 200,
            ];
            return response()->json($data);
        }
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        if (!$product) {
            return response()->json([
                'message' => 'No Product found!',
                'status' => 404,
            ], 404);
        }

        $product->status = 0;
        $product->save();
        return response()->json([
            'message' => 'Product delete successfully',
            'status' => 200,
            'status_product' => $product->status,
        ], 200);
    }
}
