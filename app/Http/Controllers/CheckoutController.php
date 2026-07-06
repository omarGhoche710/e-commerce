<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Auth;
use DB;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function validateField(Request $request)
    {
        $field = $request->input('field');
        $value = $request->input('value');

        $valid = true;
        $message = '';

        switch ($field) {
            case 'fname':
            case 'lname':
                if (strlen($value) < 2) {
                    $valid = false;
                    $message = ucfirst($field) . ' must be at least 2 characters';
                }
                break;

            case 'email':
                // Check if email is valid format
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $valid = false;
                    $message = 'Please enter a valid email address';
                }
                // Optional: Check if email already exists in database
                // elseif (User::where('email', $value)->exists()) {
                //     $valid = false;
                //     $message = 'This email is already registered';
                // }
                break;

            case 'phone':
                // Remove any non-digit characters for validation
                $cleanPhone = preg_replace('/\D/', '', $value);
                if (strlen($cleanPhone) < 10) {
                    $valid = false;
                    $message = 'Please enter a valid phone number';
                }
                break;
        }

        return response()->json([
            'valid' => $valid,
            'message' => $message
        ]);
    }

    public function checkout()
    {
        $carts = Cart::where('user_id', auth()->id())->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty!');
        }

        return view('frontend.checkout.index', ['carts' => $carts]);
    } // End Method
    public function placeOrder(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'first_name' => 'required|min:2',
            'last_name' => 'required|min:2',
            'email' => 'required|email',
            'phone' => 'required|min:10',
            'payment_method' => 'required|in:card,wallet,cod',
        ]);

        try {
            $total = Cart::join('products', 'carts.product_id', '=', 'products.id')
                ->where('carts.user_id', Auth::id())
                ->sum(DB::raw('products.new_price * carts.quantity'));
            $order = Order::create([
                'user_id' => auth()->id(),
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'payment_method' => $request->payment_method,
                'amount' => $total,
                'status' => 'new',
            ]);

            // Create order items
            $cartItems = Cart::where('user_id', Auth::id())->get();
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->new_price,
                ]);
            }

            // For now, return success with fake order number
            $orderNumber = '#NV-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
            $order->order_number = $orderNumber;
            $order->save();

            Cart::where('user_id', Auth::id())->delete();

            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'message' => 'Order placed successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to place order: ' . $e->getMessage()
            ], 500);
        }
    }
}
