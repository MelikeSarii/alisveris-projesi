<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function cartKey()
    {
        return auth()->check() ? 'cart_user_' . auth()->id() : 'cart_guest';
    }

    public function add(Product $product)
    {
        if (!$product->is_active) {
            return back()->with('error', 'Bu ürün şu anda satışta değil.');
        }

        if ($product->stock <= 0) {
            return back()->with('error', 'Bu ürün stokta yok.');
        }

        $cart = session()->get($this->cartKey(), []);

        if (isset($cart[$product->id])) {
            if ($cart[$product->id]['quantity'] < $product->stock) {
                $cart[$product->id]['quantity']++;
            } else {
                return back()->with('error', 'Stok miktarından fazla ürün ekleyemezsiniz.');
            }
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1,
            ];
        }

        session()->put($this->cartKey(), $cart);

        return back()->with('success', 'Ürün sepete eklendi.');
    }

    public function index()
    {
        $cart = session()->get($this->cartKey(), []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('frontend.cart', compact('cart', 'total'));
    }

    public function remove($id)
    {
        $cart = session()->get($this->cartKey(), []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put($this->cartKey(), $cart);

        return back()->with('success', 'Ürün sepetten çıkarıldı.');
    }

    public function clear()
    {
        session()->forget($this->cartKey());

        return back()->with('success', 'Sepet temizlendi.');
    }
}