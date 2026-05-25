<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
   public function create()
{
    $cart = session()->get($this->cartKey(), []);

    if (count($cart) == 0) {
        return redirect()->route('cart.index');
    }

    $total = 0;

    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $user = auth()->user();
    $balance = $user->balance ?? 0;

    $usedBalance = min($balance, $total);
    $cardPayment = $total - $usedBalance;

    return view('frontend.checkout', compact('cart', 'total', 'balance', 'usedBalance', 'cardPayment'));
}

   public function store(Request $request)
{
    $cart = session()->get($this->cartKey(), []);

    if (count($cart) == 0) {
        return redirect()->route('cart.index');
    }

    $total = 0;

    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $user = auth()->user();

    $balance = $user->balance ?? 0;
    $usedBalance = min($balance, $total);
    $cardPayment = $total - $usedBalance;

    foreach ($cart as $item) {
        $product = Product::find($item['id']);

        if (!$product || !$product->is_active || $product->stock < $item['quantity']) {
            return redirect()->route('cart.index')
                ->with('error', 'Sepetinizde stokta olmayan veya satıştan kaldırılmış ürün var.');
        }
    }

    $user->balance = $balance - $usedBalance;
    $user->save();

    $order = Order::create([
        'user_id' => auth()->id(),
        'total_price' => $total,
        'status' => 'admin_onayi_bekliyor',
        'address' => $request->address,
    ]);

    foreach ($cart as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item['id'],
            'quantity' => $item['quantity'],
            'price' => $item['price'],
        ]);

        $product = Product::find($item['id']);

        if ($product) {
            $product->stock = $product->stock - $item['quantity'];
            $product->save();
        }
    }

    session()->forget($this->cartKey());

    return redirect()->route('checkout.success')
        ->with('success', 'Sipariş oluşturuldu. Kullanılan bakiye: ' . $usedBalance . ' TL, karttan ödenen tutar: ' . $cardPayment . ' TL');
}

    public function success()
    {
        return view('frontend.success');
    }

    private function cartKey()
{
    return auth()->check() ? 'cart_user_' . auth()->id() : 'cart_guest';
}
}