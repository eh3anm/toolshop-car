<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function show_comment_form(Product $product)
    {
        return view('comment-form', ['product' => $product]);
    }

    public function add_comment(Request $request, Product $product)
    {
        $customer = Auth::user()?->customer;
        if (!$customer) {
            return redirect('/')->with('error', 'برای ثبت نظر ابتدا پروفایل مشتری خود را تکمیل کنید.');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:250', 'not_regex:/(fuck|boobs|dick|shit|asshole)/i'],
        ]);

        Comment::create([
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'body' => $validated['body'],
        ]);

        return redirect("/single-product/product/{$product->id}")->with('success', 'نظر شما با موفقیت ثبت شد.');
    }

    public function delete_comment(Comment $comment)
    {
        $user = Auth::user();
        $isOwner = $user?->customer && $user->customer->id === $comment->customer_id;
        $isAdmin = $user?->role === 'admin' && $user->admin;
        abort_unless($isOwner || $isAdmin, 403);

        $productId = $comment->product_id;
        $comment->delete();

        return redirect("/show-all-comments/product/{$productId}")->with('success', 'نظر با موفقیت حذف شد.');
    }

    public function edit_comment_form(Comment $comment)
    {
        $user = Auth::user();
        abort_unless($user?->customer && $user->customer->id === $comment->customer_id, 403);

        return view('edit-comment-form', ['comment' => $comment]);
    }

    public function edit_comment(Request $request, Comment $comment)
    {
        $user = Auth::user();
        abort_unless($user?->customer && $user->customer->id === $comment->customer_id, 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:250', 'not_regex:/(fuck|boobs|dick|shit|asshole)/i'],
        ]);

        $productId = $comment->product_id;
        $comment->update($validated);

        return redirect("/show-all-comments/product/{$productId}")->with('success', 'نظر شما با موفقیت بروزرسانی شد.');
    }
}
