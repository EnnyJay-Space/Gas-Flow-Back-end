<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function processPayment(Request $request, $orderId)
    {
        $order = Order::find($orderId);
        if (!$order) {
            return response()->json(["message" => "Order not found"], 404);
        }

        if ($order->payment_status === "paid") {
            return response()->json(["message" => "Order already paid"], 400);
        }

        $validator = Validator::make($request->all(), [
            "payment_gateway" => "required|string|max:50",
            "transaction_id" => "required|string|unique:payments",
            "amount" => "required|numeric|min:0",
            "currency" => "required|string|max:10",
            "status" => "required|in:pending,completed,failed,cancelled,refunded",
            "gateway_response" => "nullable|array",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $payment = Payment::create([
            "order_id" => $order->id,
            "payment_gateway" => $request->payment_gateway,
            "transaction_id" => $request->transaction_id,
            "amount" => $request->amount,
            "currency" => $request->currency,
            "status" => $request->status,
            "gateway_response" => $request->gateway_response,
            "processed_at" => now(),
        ]);

        if ($request->status === "completed") {
            $order->update(["payment_status" => "paid"]);
        } else {
            $order->update(["payment_status" => $request->status]);
        }

        return response()->json($payment, 201);
    }

    public function show($id)
    {
        $payment = Payment::with("order")->find($id);
        if (!$payment) {
            return response()->json(["message" => "Payment not found"], 404);
        }
        return response()->json($payment);
    }
}