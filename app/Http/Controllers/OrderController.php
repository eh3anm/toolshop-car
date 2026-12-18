<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function add_product_to_order(Request $request, Product $product)
    {
        $customer = Auth::user()?->customer;
        if (!$customer) {
            return redirect('/')->with('error', 'برای افزودن به سبد خرید ابتدا پروفایل خود را تکمیل کنید.');
        }

        Order::create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
        ]);

        return redirect('/shopping-cart')->with('success', 'محصول با موفقیت به سبد خرید اضافه شد.');
    }

    public function delete_from_order(Request $request, Order $order)
    {
        $customer = Auth::user()?->customer;
        abort_unless($customer && $order->customer_id === $customer->id, 403);

        $order->delete();

        return redirect('/shopping-cart')->with('success', 'محصول با موفقیت از سبد خرید حذف شد.');
    }
}
