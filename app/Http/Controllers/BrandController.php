<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BrandController extends Controller
{
    private function ensureAdmin(): void
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'admin' && $user->admin, 403);
    }

    public function add_brand_form()
    {
        $this->ensureAdmin();

        return view('add-brand-from');
    }

    public function add_brand(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('brands', 'name')],
        ]);

        Brand::create($validated);

        return redirect('/')->with('success', 'برند جدید با موفقیت اضافه شد.');
    }
}
