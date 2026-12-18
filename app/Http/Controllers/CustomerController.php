<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Purchasehistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function buy()
    {
        $customer = Auth::user()?->customer;
        if (!$customer) {
            return redirect('/')->with('error', 'پروفایل مشتری یافت نشد.');
        }

        $cartOrders = Order::where('customer_id', $customer->id)->get();
        if ($cartOrders->isEmpty()) {
            return back()->with('error', 'سبد خرید شما خالی است.');
        }

        DB::transaction(function () use ($customer, $cartOrders): void {
            foreach ($cartOrders as $order) {
                Purchasehistory::create([
                    'customer_id' => $customer->id,
                    'product_id' => (string) $order->product_id,
                ]);
            }

            Order::where('customer_id', $customer->id)->delete();
        });

        return redirect('/')->with('success', 'خرید شما با موفقیت ثبت و نهایی شد.');
    }
}
