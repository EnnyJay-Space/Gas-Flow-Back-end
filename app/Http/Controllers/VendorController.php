<?php

namespace App\Http\Controllers;

use App\Models\VendorProfile;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = VendorProfile::with("user")->get();
        return response()->json($vendors);
    }

    public function show($id)
    {
        $vendor = VendorProfile::with(["user", "products"])->find($id);
        if (!$vendor) {
            return response()->json(["message" => "Vendor not found"], 404);
        }
        return response()->json($vendor);
    }

    public function update(Request $request, $id)
    {
        $vendor = VendorProfile::find($id);
        if (!$vendor) {
            return response()->json(["message" => "Vendor not found"], 404);
        }

        $validator = Validator::make($request->all(), [
            "business_name" => "sometimes|required|string|max:255",
            "business_address" => "sometimes|required|string",
            "latitude" => "sometimes|required|numeric",
            "longitude" => "sometimes|required|numeric",
            "operating_hours" => "sometimes|array",
            "delivery_radius" => "sometimes|integer",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $vendor->update($request->all());
        return response()->json($vendor);
    }

    public function addProduct(Request $request, $vendorId)
    {
        $vendor = VendorProfile::find($vendorId);
        if (!$vendor) {
            return response()->json(["message" => "Vendor not found"], 404);
        }

        $validator = Validator::make($request->all(), [
            "name" => "required|string|max:255",
            "description" => "nullable|string",
            "price" => "required|numeric",
            "stock_quantity" => "required|integer",
            "unit" => "required|string|max:50",
            "category" => "required|string|max:100",
            "image_url" => "nullable|url",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $product = $vendor->products()->create($request->all());
        return response()->json($product, 201);
    }

    public function updateProduct(Request $request, $vendorId, $productId)
    {
        $product = Product::where("vendor_id", $vendorId)->find($productId);
        if (!$product) {
            return response()->json(["message" => "Product not found for this vendor"], 404);
        }

        $validator = Validator::make($request->all(), [
            "name" => "sometimes|required|string|max:255",
            "description" => "nullable|string",
            "price" => "sometimes|required|numeric",
            "stock_quantity" => "sometimes|required|integer",
            "unit" => "sometimes|required|string|max:50",
            "category" => "sometimes|required|string|max:100",
            "image_url" => "nullable|url",
            "is_active" => "sometimes|boolean",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $product->update($request->all());
        return response()->json($product);
    }

    public function deleteProduct($vendorId, $productId)
    {
        $product = Product::where("vendor_id", $vendorId)->find($productId);
        if (!$product) {
            return response()->json(["message" => "Product not found for this vendor"], 404);
        }

        $product->delete();
        return response()->json(["message" => "Product deleted successfully"], 204);
    }
}