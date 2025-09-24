<?php

namespace App\Http\Controllers;

use App\Models\CustomerProfile;
use App\Models\SavedAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function show($id)
    {
        $customer = CustomerProfile::with(["user", "savedAddresses"])->find($id);
        if (!$customer) {
            return response()->json(["message" => "Customer not found"], 404);
        }
        return response()->json($customer);
    }

    public function update(Request $request, $id)
    {
        $customer = CustomerProfile::find($id);
        if (!$customer) {
            return response()->json(["message" => "Customer not found"], 404);
        }

        $validator = Validator::make($request->all(), [
            "loyalty_points" => "sometimes|integer|min:0",
            "preferred_payment_method" => "sometimes|string|max:50",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $customer->update($request->all());
        return response()->json($customer);
    }

    public function addAddress(Request $request, $customerId)
    {
        $customer = CustomerProfile::find($customerId);
        if (!$customer) {
            return response()->json(["message" => "Customer not found"], 404);
        }

        $validator = Validator::make($request->all(), [
            "label" => "nullable|string|max:100",
            "address_line1" => "required|string",
            "address_line2" => "nullable|string",
            "city" => "required|string|max:100",
            "state" => "required|string|max:100",
            "postal_code" => "nullable|string|max:20",
            "country" => "required|string|max:100",
            "latitude" => "required|numeric",
            "longitude" => "required|numeric",
            "is_default" => "boolean",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $address = $customer->savedAddresses()->create($request->all());
        return response()->json($address, 201);
    }

    public function updateAddress(Request $request, $customerId, $addressId)
    {
        $address = SavedAddress::where("customer_id", $customerId)->find($addressId);
        if (!$address) {
            return response()->json(["message" => "Address not found for this customer"], 404);
        }

        $validator = Validator::make($request->all(), [
            "label" => "sometimes|nullable|string|max:100",
            "address_line1" => "sometimes|required|string",
            "address_line2" => "sometimes|nullable|string",
            "city" => "sometimes|required|string|max:100",
            "state" => "sometimes|required|string|max:100",
            "postal_code" => "sometimes|nullable|string|max:20",
            "country" => "sometimes|required|string|max:100",
            "latitude" => "sometimes|required|numeric",
            "longitude" => "sometimes|required|numeric",
            "is_default" => "sometimes|boolean",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $address->update($request->all());
        return response()->json($address);
    }

    public function deleteAddress($customerId, $addressId)
    {
        $address = SavedAddress::where("customer_id", $customerId)->find($addressId);
        if (!$address) {
            return response()->json(["message" => "Address not found for this customer"], 404);
        }

        $address->delete();
        return response()->json(["message" => "Address deleted successfully"], 204);
    }
}