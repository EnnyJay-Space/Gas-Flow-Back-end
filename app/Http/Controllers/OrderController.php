<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(["customerProfile.user", "vendorProfile.user", "orderItems.product"]);

        if ($request->user()->user_type === "customer") {
            $orders->where("customer_id", $request->user()->customerProfile->id);
        } elseif ($request->user()->user_type === "vendor") {
            $orders->where("vendor_id", $request->user()->vendorProfile->id);
        }

        return response()->json($orders->get());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "vendor_id" => "required|exists:vendor_profiles,id",
            "delivery_address" => "required|string",
            "delivery_latitude" => "required|numeric",
            "delivery_longitude" => "required|numeric",
            "items" => "required|array|min:1",
            "items.*.product_id" => "required|exists:products,id",
            "items.*.quantity" => "required|integer|min:1",
            "special_instructions" => "nullable|string",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $customerProfile = $request->user()->customerProfile;
        if (!$customerProfile) {
            return response()->json(["message" => "Customer profile not found"], 404);
        }

        $subtotal = 0;
        foreach ($request->items as $item) {
            $product = Product::find($item["product_id"]);
            if (!$product || $product->stock_quantity < $item["quantity"]) {
                return response()->json(["message" => "Product out of stock or not found"], 400);
            }
            $subtotal += $product->price * $item["quantity"];
        }

        $deliveryFee = 5.00; // Example delivery fee
        $taxAmount = $subtotal * 0.05; // Example tax
        $totalAmount = $subtotal + $deliveryFee + $taxAmount;

        $order = Order::create([
            "order_number" => "ORD-" . Str::random(10),
            "customer_id" => $customerProfile->id,
            "vendor_id" => $request->vendor_id,
            "delivery_address" => $request->delivery_address,
            "delivery_latitude" => $request->delivery_latitude,
            "delivery_longitude" => $request->delivery_longitude,
            "order_status" => "pending",
            "subtotal" => $subtotal,
            "delivery_fee" => $deliveryFee,
            "tax_amount" => $taxAmount,
            "total_amount" => $totalAmount,
            "payment_status" => "pending",
            "special_instructions" => $request->special_instructions,
        ]);

        foreach ($request->items as $item) {
            $product = Product::find($item["product_id"]);
            OrderItem::create([
                "order_id" => $order->id,
                "product_id" => $product->id,
                "quantity" => $item["quantity"],
                "unit_price" => $product->price,
                "total_price" => $product->price * $item["quantity"],
            ]);
            $product->decrement("stock_quantity", $item["quantity"]);
        }

        return response()->json($order->load(["orderItems.product"]), 201);
    }

    public function show($id)
    {
        $order = Order::with(["customerProfile.user", "vendorProfile.user", "orderItems.product", "payment", "review", "deliveryTracking"])->find($id);

        if (!$order) {
            return response()->json(["message" => "Order not found"], 404);
        }

        if (auth()->user()->user_type === "customer" && $order->customer_id !== auth()->user()->customerProfile->id) {
            return response()->json(["message" => "Unauthorized"], 403);
        }

        if (auth()->user()->user_type === "vendor" && $order->vendor_id !== auth()->user()->vendorProfile->id) {
            return response()->json(["message" => "Unauthorized"], 403);
        }

        return response()->json($order);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);
        if (!$order) {
            return response()->json(["message" => "Order not found"], 404);
        }

        if (auth()->user()->user_type !== "vendor" && auth()->user()->user_type !== "admin") {
            return response()->json(["message" => "Unauthorized"], 403);
        }

        $validator = Validator::make($request->all(), [
            "order_status" => "required|in:pending,accepted,preparing,in_transit,delivered,cancelled",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $order->update(["order_status" => $request->order_status]);
        return response()->json($order);
    }
}