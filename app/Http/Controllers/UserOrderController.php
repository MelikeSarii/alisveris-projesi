<?php

namespace App\Http\Controllers;

use App\Models\Order;

class UserOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('frontend.my-orders', compact('orders'));
    }

    public function markAsDelivered(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status === 'teslim_edildi') {
            $order->update([
                'status' => 'teslim_alindi',
            ]);
        }

        return redirect()->route('my.orders');
    }

    public function cancel(Order $order)
{
    if ($order->user_id !== auth()->id()) {
        abort(403);
    }

    if ($order->status === 'admin_onayi_bekliyor') {
        $user = auth()->user();

        $user->balance += $order->total_price;
        $user->save();

        $order->update([
            'status' => 'iptal_edildi',
        ]);
    }

    return redirect()->route('my.orders');
}
}