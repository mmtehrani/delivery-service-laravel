<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateOrderRequest;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Traits\Api;

class OrderController 
{
    use Api;
    
    public function index(Request $request)
    {
        $where = [
            ['deleted_at', '=', null]
        ];

        if ($request->has('barcode')) {
            array_push($where, ['barcode', '=', $request->barcode]);
        }

        if ($request->has('status')) {
            array_push($where, ['status', '=', $request->status]);
        }
        $orders = Order::where($where)->orderBy('created_at', 'desc')->paginate(10);
        if ($orders && $orders->count() > 0) {
            return $this->apiResponse(200, null, $orders);
        } else {
            return $this->apiResponse(404, 'There is no orders with your query!');
        }
    }

    public function store(CreateOrderRequest $request)
    {
        $order = Order::create($request->validated());
        return $this->apiResponse(201, 'Order created successfully.', $order);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, $barcode)
    {
        $order = Order::where('barcode', $barcode)->first();

        if (!$order) {
            return $this->apiResponse(404, 'Order not found.');
        }

        $order->status = $request->status;
        $order->save();

        return $this->apiResponse(200, 'Order status updated successfully.', $order);
    }

    public function delete($barcode)
    {
        $order = Order::where('barcode', $barcode)->first();

        if (!$order) {
            return $this->apiResponse(404, 'Order not found.');
        }

        if ($order->status !== 'Registered') {
            return $this->apiResponse(403, 'Only orders with status "Registered" can be deleted.');
        }

        $order->delete();
        return $this->apiResponse(200, 'Order deleted successfully.');
    }
}
