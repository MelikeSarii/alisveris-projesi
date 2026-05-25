<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function nextStatus(Order $order)
    {
        $statuses = [
            'admin_onayi_bekliyor',
            'urunler_tedarik_ediliyor',
            'urunler_kutulaniyor',
            'kargoya_verildi',
            'yola_cikti',
            'teslim_edildi',
        ];

        $currentIndex = array_search($order->status, $statuses);

        if ($currentIndex !== false && $currentIndex < count($statuses) - 1) {
            $order->update([
                'status' => $statuses[$currentIndex + 1],
            ]);
        }

        return redirect()->route('admin.orders.index');
    }

    public function invoice($id)
{
    $order = \App\Models\Order::with(['user', 'items.product'])->findOrFail($id);

    return view('admin.orders.invoice', compact('order'));
}
}