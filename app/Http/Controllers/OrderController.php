<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;

class OrderController extends Controller
{
public function checkout(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'payment_method' => 'required|string',
    ]);

    // ✅ BLOCK DUPLICATE ACTIVE ORDER
    $existingOrder = Order::where('user_id', $user->id)
        ->whereIn('order_status', ['processing', 'pending'])
        ->first();

    if ($existingOrder) {
        return response()->json([
            'success' => false,
            'message' => 'You already have an active order. Please complete it first.',
            'order_id' => $existingOrder->id,
        ], 409);
    }

    // ✅ Load cart
    $cartItems = Cart::where('user_id', $user->id)->with('course')->get();

    if ($cartItems->isEmpty()) {
        return response()->json(['success' => false, 'message' => 'Cart is empty'], 400);
    }

    // ✅ Calculate total
    $total = 0;
    foreach ($cartItems as $ci) {
        $price = $ci->course->sellprice ?? 0;
        $qty   = $ci->quantity ?? 1;
        $total += ($price * $qty);
    }

    DB::beginTransaction();
    try {

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD' . time() . rand(100,999),
            'total_amount' => $total,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'order_status' => 'processing',
        ]);

        foreach ($cartItems as $ci) {
            OrderItem::create([
                'order_id' => $order->id,
                'course_id' => $ci->course_id,
                'price' => $ci->course->sellprice ?? 0,
                'quantity' => $ci->quantity ?? 1,
            ]);
        }

        // ✅ Clear cart after order created
        Cart::where('user_id', $user->id)->delete();

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'amount' => $total,
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Checkout failed: ' . $e->getMessage()
        ], 500);
    }
}


    // call this after payment success to update status
    public function paymentSuccess(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
            'payment_id' => 'nullable|string',
            'payment_status' => 'required|string' // 'paid' or 'failed'
        ]);

        $order = Order::find($request->order_id);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        $order->update([
            'payment_status' => $request->payment_status,
            'order_status' => $request->payment_status === 'paid' ? 'completed' : $order->order_status,
            'meta' => array_merge($order->meta ?? [], [
                'payment_id' => $request->payment_id ?? null
            ])
        ]);

        return response()->json(['success' => true, 'order' => $order]);
    }

    // optional: get order with full information
public function orderDetails($id)
{
    $order = Order::with(['items.course', 'user'])->find($id);

    if (!$order) {
        return response()->json(['success' => false, 'message' => 'Order not found'], 404);
    }

    return response()->json(['success' => true, 'order' => $order]);
}




public function myOrders(Request $request)
{
    $user = $request->user(); // ✅ SAFER THAN auth()->user()

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated user'
        ], 401);
    }

    $orders = Order::where('user_id', $user->id)
        ->latest()
        ->get();

    return response()->json([
        'success' => true,
        'orders' => $orders
    ]);
}

// ✅ MASTER ORDER LIST (ADMIN)
public function adminOrders()
{
    $orders = Order::with('user')->latest()->get();
    return view('admin.orders.index', compact('orders'));
}

// ✅ ORDER DETAILS WITH ITEMS
public function adminOrderDetails($id)
{
    $order = Order::with(['items.course', 'user'])->findOrFail($id);
    return view('admin.orders.details', compact('order'));
}




//  this ws confarm order function

public function confirmOrder($id)
{
    DB::beginTransaction();

    try {

        $order = Order::with(['items.course', 'user'])->findOrFail($id);

        // ✅ Prevent duplicate enrollment
        if ($order->order_status == 'completed') {
            return back()->with('error', 'Order already confirmed!');
        }

        foreach ($order->items as $item) {

            // ✅ Prevent same course duplicate
            $already = DB::table('indrolement')
                ->where('student_id', $order->user_id)
                ->where('cores_id', $item->course_id)
                ->first();

            if (!$already) {
                DB::table('indrolement')->insert([
                    'student_id' => $order->user_id,
                    'cores_id'   => $item->course_id,
                    'sell_price'=> $item->price,
                    'mrp'        => $item->course->mrp ?? $item->price,
                    'created_at'=> now(),
                    'updated_at'=> now(),
                ]);
            }
        }

        // ✅ Update order status
        $order->update([
            'order_status' => 'completed',
            'payment_status' => 'paid',
        ]);

        DB::commit();

        return back()->with('success', 'Student successfully enrolled in all courses! ✅');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }}










    ////////////////////////////////////////////////////
    

}
