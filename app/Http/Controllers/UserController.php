<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProfileRequest;
use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Models\Customer;
use App\Models\Login;
use App\Models\Order;
use App\Models\Product;
use App\Models\Profile;
use App\Models\User;
use App\Rules\IranianPostalCode;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class UserController extends Controller
{
    public function showCorrectHomePage()
    {
        if (Auth::check()) {
            $banUser = DB::table('bans')->where('user_id', Auth::id())->first();
            if (!$banUser) {
                return view('logged-in-user');
            }

            return view('banned-user-page');
        }

        return view('index');
    }

    public function register(UserRegisterRequest $userRegisterRequest)
    {
        $validated = $userRegisterRequest->validated();
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);
        Auth::login($user);

        Login::updateOrCreate(
            ['user_id' => $user->id],
            ['last_time_login' => Carbon::now()->toDateTimeString()]
        );

        return redirect('/')->with('success', 'با موفقیت ثبت نام شدید.');
    }

    public function login(UserLoginRequest $userLoginRequest)
    {
        $validated = $userLoginRequest->validated();
        if (Auth::attempt($validated)) {
            $userLoginRequest->session()->regenerate();
            Login::updateOrCreate(
                ['user_id' => Auth::id()],
                ['last_time_login' => Carbon::now()->toDateTimeString()]
            );

            return redirect('/')->with('success', 'ورود موفقیت آمیز بود.');
        }

        return redirect('/')->with('error', 'ایمیل یا رمز عبور اشتباه است.');
    }

    public function show_complete_profile_form(User $user)
    {
        abort_unless(Auth::id() === $user->id, 403);

        return view('complete-profile-form', ['user' => $user]);
    }

    public function complete_profile(CreateProfileRequest $createProfileRequest, User $user)
    {
        abort_unless(Auth::id() === $user->id, 403);

        $validated = $createProfileRequest->validated();
        Profile::updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        if ($user->role !== 'admin') {
            Customer::firstOrCreate(['user_id' => $user->id]);
        }

        return redirect('/')->with('success', 'پروفایل با موفقیت تکمیل شد.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'خروج موفقیت آمیز بود.');
    }

    public function user_single_profile(User $user)
    {
        if ($user->role !== 'admin' && $user->customer) {
            $comments = $user->customer->comments()->with('product')->latest()->get();
            $productsThatBuy = Order::with('product')
                ->where('customer_id', $user->customer->id)
                ->get();

            return view('profile-users', [
                'user' => $user,
                'comments' => $comments,
                'products_that_buy' => $productsThatBuy,
            ]);
        }

        return view('profile-users', [
            'user' => $user,
            'comments' => collect(),
            'products_that_buy' => collect(),
        ]);
    }

    public function user_information_form(User $user)
    {
        abort_unless(Auth::id() === $user->id, 403);

        return view('user-information-form', ['user' => $user]);
    }

    public function change_user_information(Request $request, User $user)
    {
        abort_unless(Auth::id() === $user->id, 403);

        $validatedUser = $request->validate([
            'first_name' => ['sometimes', 'string', 'max:100'],
            'last_name' => ['sometimes', 'string', 'max:100'],
        ]);
        $user->update($validatedUser);

        $validatedProfile = $request->validate([
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
            'postal_code' => ['sometimes', 'nullable', new IranianPostalCode()],
        ]);

        if ($user->profile) {
            $user->profile->update($validatedProfile);
        }

        return redirect('/')->with('success', 'تغییرات با موفقیت اعمال شد.');
    }

    public function user_password_form(User $user)
    {
        abort_unless(Auth::id() === $user->id, 403);

        return view('user-password-form', ['user' => $user]);
    }

    public function change_user_password(Request $request, User $user)
    {
        abort_unless(Auth::id() === $user->id, 403);

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8'],
        ]);

        if (Hash::check($validated['current_password'], $user->password)) {
            $user->password = Hash::make($validated['new_password']);
            $user->save();

            return redirect('/')->with('success', 'رمز عبور با موفقیت بروزرسانی شد.');
        }

        return redirect('/')->with('error', 'رمز عبور فعلی را اشتباه وارد کرده‌اید.');
    }

    public function show_avatar_form()
    {
        return view('avatar-form');
    }

    public function set_profile_user(Request $request, User $user)
    {
        abort_unless(Auth::id() === $user->id, 403);

        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            if (!$request->hasFile('avatar')) {
                return back()->with('error', 'عکسی انتخاب نکرده‌اید.');
            }

            if ($user->avatar && Storage::disk('public')->exists($user->avatar->path)) {
                Storage::disk('public')->delete($user->avatar->path);
            }

            $manager = new ImageManager(new Driver());
            $image = $manager->read($request->file('avatar'));
            $image->cover(200, 200);

            $filename = 'avatars/user-' . $user->id . '-' . uniqid() . '.jpg';

            if (!Storage::disk('public')->put($filename, $image->toJpeg(80))) {
                throw new \RuntimeException('ذخیره‌سازی تصویر ممکن نشد.');
            }

            $user->avatar()->updateOrCreate(
                ['user_id' => $user->id],
                ['path' => $filename]
            );

            return back()->with('success', 'آواتار با موفقیت آپلود شد.');
        } catch (\Throwable $e) {
            return back()->with('error', 'خطا در آپلود تصویر: ' . $e->getMessage());
        }
    }

    public function search_by_user_input(Request $request)
    {
        $term = trim((string) $request->input('term', ''));

        if ($term === '') {
            return redirect()->back()->with('error', 'لطفاً عبارتی برای جستجو وارد کنید.');
        }

        $products = Product::with(['brand', 'category', 'image'])
            ->where(function ($query) use ($term) {
                $query->where('title', 'like', "%{$term}%")
                    ->orWhere('information', 'like', "%{$term}%")
                    ->orWhere('vehicle', 'like', "%{$term}%");
            })
            ->paginate(9)
            ->withQueryString();

        return view('search-result', ['products' => $products]);
    }

    public function search_by_brand(string $brandName)
    {
        $products = Product::with(['brand', 'category', 'image'])
            ->whereHas('brand', function ($query) use ($brandName) {
                $query->where('name', 'like', "%{$brandName}%");
            })
            ->paginate(9);

        return view('search-result', ['products' => $products]);
    }

    public function search_by_category(string $categoryName)
    {
        $products = Product::with(['brand', 'category', 'image'])
            ->whereHas('category', function ($query) use ($categoryName) {
                $query->where('name', 'like', "%{$categoryName}%");
            })
            ->paginate(9);

        return view('search-result', ['products' => $products]);
    }
}
