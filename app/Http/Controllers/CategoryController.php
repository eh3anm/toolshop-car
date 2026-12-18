<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    private function ensureAdmin(): void
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'admin' && $user->admin, 403);
    }

    public function show_category_form()
    {
        $this->ensureAdmin();

        return view('add-category-form');
    }

    public function add_category(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')],
        ]);

        Category::create($validated);

        return redirect('/')->with('success', 'دسته‌بندی جدید با موفقیت افزوده شد.');
    }
}
