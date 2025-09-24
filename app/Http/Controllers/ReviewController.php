<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::with(["order.customerProfile.user", "order.vendorProfile.user"]);

        if ($request->user()->user_type === "customer") {
            $reviews->where("customer_id", $request->user()->customerProfile->id);
        } elseif ($request->user()->user_type === "vendor") {
            $reviews->where("vendor_id", $request->user()->vendorProfile->id);
        }

        return response()->json($reviews->get());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "order_id" => "required|exists:orders,id",
            "rating" => "required|integer|min:1|max:5",
            "comment" => "nullable|string",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $review = Review::create($request->all());
        return response()->json($review, 201);
    }

    public function show($id)
    {
        $review = Review::with("order.customerProfile.user", "order.vendorProfile.user")->find($id);
        if (!$review) {
            return response()->json(["message" => "Review not found"], 404);
        }
        return response()->json($review);
    }
}