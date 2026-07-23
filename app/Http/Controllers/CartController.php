<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $products = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product) {
                $products[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity,
                ];
                $total += $product->price * $quantity;
            }
        }

        return view('cart.index', compact('products', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->quantity > $product->stock) {
            return back()->with('error', 'No hay suficiente stock disponible.');
        }

        $cart = session()->get('cart', []);
        $cart[$request->product_id] = ($cart[$request->product_id] ?? 0) + $request->quantity;
        session()->put('cart', $cart);

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $cart = session()->get('cart', []);
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->quantity > $product->stock) {
            return back()->with('error', 'No hay suficiente stock disponible.');
        }

        $cart = session()->get('cart', []);
        $cart[$request->product_id] = $request->quantity;
        session()->put('cart', $cart);

        return back()->with('success', 'Carrito actualizado.');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'El carrito está vacío.');
        }

        $products = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product && $product->stock >= $quantity) {
                $products[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                ];
                $total += $product->price * $quantity;
            } else {
                return back()->with('error', "No hay suficiente stock para {$product->name}.");
            }
        }

        return view('cart.checkout', compact('products', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'El carrito está vacío.');
        }

        $total = 0;
        $orderItems = [];

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product && $product->stock >= $quantity) {
                $total += $product->price * $quantity;
                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                ];
                $product->decrement('stock', $quantity);
            } else {
                return back()->with('error', "No hay suficiente stock para {$product->name}.");
            }
        }

        $order = Order::create([
            'status' => 'pending',
            'total' => $total,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
        ]);

        foreach ($orderItems as $item) {
            OrderItem::create(array_merge($item, ['order_id' => $order->id]));
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', 'Pedido realizado con éxito.');
    }
}
