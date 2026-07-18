<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Cart khali hai!');
        }
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('checkout.index', compact('cart', 'total'));
    }

    public function place(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'phone'    => 'required',
            'address'  => 'required',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        $order = Order::create([
            'user_id'          => auth()->id(),
            'order_number'     => 'ORD-' . strtoupper(Str::random(8)),
            'total_amount'     => $total,
            'status'           => 'pending',
            'payment_method'   => $request->payment_method ?? 'cod',
            'payment_status'   => 'unpaid',
            'shipping_address' => $request->address,
            'phone'            => $request->phone,
        ]);

        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $id,
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);

            // Stock kam karo
            Product::where('id', $id)->decrement('stock', $item['quantity']);
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)
               ->with('success', 'Order place ho gaya!');
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
                  ->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
                 ->with('items.product')
                 ->findOrFail($id);
        return view('orders.show', compact('order'));
    }
}