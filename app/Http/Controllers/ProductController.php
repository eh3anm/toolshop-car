<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Image;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ProductController extends Controller
{
    private function ensureAdmin(): void
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'admin' && $user->admin, 403);
    }

    public function show_product_sale_form()
    {
        $this->ensureAdmin();
        $brands = Brand::orderBy('name')->get(['id', 'name']);
        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('add-product-form', ['categories' => $categories, 'brands' => $brands]);
    }

    public function put_product_for_sale(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'brand' => ['required', 'string', 'exists:brands,name'],
            'category' => ['required', 'string', 'exists:categories,name'],
            'title' => ['required', 'string', 'max:255'],
            'information' => ['required', 'string', 'max:1000'],
            'value' => ['required', 'numeric', 'min:0'],
            'vehicle' => ['required', 'string', 'max:255'],
        ]);

        $brand = Brand::where('name', $validated['brand'])->firstOrFail();
        $category = Category::where('name', $validated['category'])->firstOrFail();

        $product = Product::create([
            'admin_id' => Auth::user()->admin->id,
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'title' => $validated['title'],
            'information' => $validated['information'],
            'value' => (string) $validated['value'],
            'vehicle' => $validated['vehicle'],
        ]);

        return view('product-image-form', ['product' => $product]);
    }

    public function show_product_image_form()
    {
        $this->ensureAdmin();

        return view('product-image-form');
    }

    public function set_product_image(Request $request, Product $product)
    {
        $this->ensureAdmin();

        $request->validate([
            'image_product' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($product->image && Storage::disk('public')->exists($product->image->path)) {
            Storage::disk('public')->delete($product->image->path);
        }

        $manager = new ImageManager(new Driver());
        $image = $manager->read($request->file('image_product'));
        $image->cover(500, 500);

        $filename = 'images/product-' . $product->id . '-' . uniqid() . '.jpg';
        Storage::disk('public')->put($filename, $image->toJpeg(80));

        Image::updateOrCreate(
            ['product_id' => $product->id],
            ['path' => $filename]
        );

        return redirect("/single-product/product/{$product->id}")
            ->with('success', 'تصویر محصول با موفقیت ذخیره شد.');
    }

    public function get_all_productions()
    {
        $allProductions = Product::with(['brand', 'category', 'image'])
            ->latest()
            ->paginate(9);

        return view('list-all-productions', ['productions' => $allProductions]);
    }

    public function show_single_product(Product $product)
    {
        $product->load(['brand', 'category', 'image']);

        return view('single-product-page', ['product' => $product]);
    }

    public function show_all_comments_of_product(Product $product)
    {
        $comments = $product->comments()
            ->with('customer.user')
            ->latest()
            ->paginate(10);

        return view('all-comments-of-product', ['comments' => $comments, 'product' => $product]);
    }

    public function show_shopping_cart()
    {
        $customer = Auth::user()?->customer;
        if (!$customer) {
            return redirect('/')->with('error', 'برای مشاهده سبد خرید ابتدا پروفایل مشتری خود را تکمیل کنید.');
        }

        $products = Product::with(['brand', 'category', 'image'])
            ->join('orders', 'products.id', '=', 'orders.product_id')
            ->where('orders.customer_id', $customer->id)
            ->select('products.*', 'orders.id as order_row_id')
            ->paginate(10);

        $totalValue = Order::where('customer_id', $customer->id)
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->sum('products.value');

        return view('shopping-cart', ['productions' => $products, 'fee' => $totalValue]);
    }

    public function delete_product_from_list_product(Product $product)
    {
        $this->ensureAdmin();

        if ($product->image && Storage::disk('public')->exists($product->image->path)) {
            Storage::disk('public')->delete($product->image->path);
        }
        $product->delete();

        return redirect('/all-productions')->with('success', 'محصول با موفقیت از صفحه فروش حذف شد.');
    }
}
