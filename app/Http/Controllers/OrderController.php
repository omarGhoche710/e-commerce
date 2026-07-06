<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function new_orders()
    {
        $orders = Order::where('status', 'new')->latest()->paginate(10);
        return view('backend.orders.new-orders', compact('orders'));
    } // End Method

    public function old_orders()
    {
        $orders = Order::where('status', 'old')->latest()->paginate(10);
        return view('backend.orders.old-orders', compact('orders'));
    } // End Method

    public function order_delete($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json(['message' => 'Order deleted successfully']);
    } // End Method

    public function orders_delete_all(Request $request)
    {
        $type = $request->type;

        if ($type == 'new') {
            $deleted = Order::where('status', 'new')->delete();
        } elseif ($type == 'old') {
            $deleted = Order::where('status', 'old')->delete();
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Invalid type.'
            ]);
        }

        if ($deleted > 0) {
            return response()->json([
                'status' => true,
                'message' => "$deleted orders deleted successfully!"
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'No orders found to delete.'
            ]);
        }
    }

}
