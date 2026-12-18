<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Customer;
use App\Models\Login;
use App\Models\Order;
use App\Models\Product;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed realistic Persian automotive spare-parts store data.
     */
    public function run(): void
    {
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@toolshop.ir'],
            [
                'first_name' => 'احسان',
                'last_name' => 'خدادوست',
                'password' => Hash::make('Admin1234!'),
                'role' => 'admin',
            ]
        );

        Profile::firstOrCreate(
            ['user_id' => $adminUser->id],
            [
                'phone' => '09123456789',
                'address' => 'تهران، خیابان ملت، پاساژ کاشانی',
                'postal_code' => '1143943111',
            ]
        );

        Login::firstOrCreate(
            ['user_id' => $adminUser->id],
            ['last_time_login' => now()->toDateTimeString()]
        );

        $admin = Admin::firstOrCreate(
            ['user_id' => $adminUser->id],
            [
                'national_code' => '0013542419',
                'information' => 'مدیر ارشد فروشگاه لوازم یدکی خودرو',
                'age' => '28',
            ]
        );

        $customerUser = User::firstOrCreate(
            ['email' => 'customer@toolshop.ir'],
            [
                'first_name' => 'سارا',
                'last_name' => 'محمدی',
                'password' => Hash::make('Customer1234!'),
                'role' => 'customer',
            ]
        );

        Profile::firstOrCreate(
            ['user_id' => $customerUser->id],
            [
                'phone' => '09129876543',
                'address' => 'تهران، سعادت‌آباد، بلوار فرهنگ',
                'postal_code' => '1997734111',
            ]
        );

        Login::firstOrCreate(
            ['user_id' => $customerUser->id],
            ['last_time_login' => now()->toDateTimeString()]
        );

        $customer = Customer::firstOrCreate(['user_id' => $customerUser->id]);

        $brands = collect(['بوش (Bosch)', 'والئو (Valeo)', 'ایساکو (ISACO)', 'عظام (Ezam)', 'سایپا یدک'])
            ->mapWithKeys(fn (string $name) => [$name => Brand::firstOrCreate(['name' => $name])]);

        $categories = collect(['سیستم ترمز', 'فیلتر و روغن', 'سیستم برق و جرقه', 'کلاچ و انتقال قدرت', 'جلوبندی و تعلیق'])
            ->mapWithKeys(fn (string $name) => [$name => Category::firstOrCreate(['name' => $name])]);

        $productsData = [
            [
                'title' => 'لنت ترمز جلو سرامیکی بوش',
                'brand' => 'بوش (Bosch)',
                'category' => 'سیستم ترمز',
                'vehicle' => 'پژو ۲۰۶ / رانا / ۲۰۷',
                'value' => '1850000',
                'information' => 'لنت ترمز بدون صدا و کم‌گردوغبار با عمر طولانی و ترمزگیری دقیق در شرایط بارانی.',
                'demo_image' => 'brake-pads.svg',
            ],
            [
                'title' => 'کیت کامل دیسک و صفحه کلاچ والئو',
                'brand' => 'والئو (Valeo)',
                'category' => 'کلاچ و انتقال قدرت',
                'vehicle' => 'پژو ۴۰۵ / پارس / سمند XU7',
                'value' => '4950000',
                'information' => 'کیت اصلی والئو فرانسه شامل دیسک، صفحه و بلبرینگ کلاچ با تعویض دنده نرم.',
                'demo_image' => 'clutch-kit.svg',
            ],
            [
                'title' => 'شمع موتور ایریدیوم پلاس بوش (دست ۴ عددی)',
                'brand' => 'بوش (Bosch)',
                'category' => 'سیستم برق و جرقه',
                'vehicle' => 'دنا پلاس / سمند EF7',
                'value' => '1420000',
                'information' => 'بهبود احتراق، کاهش مصرف سوخت و استارت سریع در هوای سرد.',
                'demo_image' => 'spark-plugs.svg',
            ],
            [
                'title' => 'کمک‌فنر گازی جلو عظام',
                'brand' => 'عظام (Ezam)',
                'category' => 'جلوبندی و تعلیق',
                'vehicle' => 'پراید ۱۳۱ / تیبا / ساینا',
                'value' => '1280000',
                'information' => 'جذب ضربات جاده و افزایش پایداری خودرو در پیچ‌ها با گارانتی اصالت.',
                'demo_image' => 'shock-absorber.svg',
            ],
            [
                'title' => 'پکیج فیلتر روغن، هوا و کابین ایساکو',
                'brand' => 'ایساکو (ISACO)',
                'category' => 'فیلتر و روغن',
                'vehicle' => 'پژو پارس TU5 / ۲۰۷i',
                'value' => '640000',
                'information' => 'ست کامل سرویس دوره‌ای ۵۰۰۰ کیلومتر با کاغذ فیلتر استاندارد.',
                'demo_image' => 'filter-kit.svg',
            ],
            [
                'title' => 'دیسک ترمز چرخ جلو تهویه‌دار سایپا یدک',
                'brand' => 'سایپا یدک',
                'category' => 'سیستم ترمز',
                'vehicle' => 'کوییک / تیبا ۲ / ساینا S',
                'value' => '2150000',
                'information' => 'ساخته‌شده از چدن مقاوم در برابر تاب‌برداشتن و حرارت بالا.',
                'demo_image' => 'brake-disc.svg',
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $item) {
            $product = Product::firstOrCreate(
                ['title' => $item['title']],
                [
                    'admin_id' => $admin->id,
                    'brand_id' => $brands[$item['brand']]->id,
                    'category_id' => $categories[$item['category']]->id,
                    'vehicle' => $item['vehicle'],
                    'value' => $item['value'],
                    'information' => $item['information'],
                ]
            );

            $src = public_path('images/demo/' . $item['demo_image']);
            if (is_file($src)) {
                $dest = 'images/' . $item['demo_image'];
                \Illuminate\Support\Facades\Storage::disk('public')->put($dest, file_get_contents($src));
                \App\Models\Image::updateOrCreate(
                    ['product_id' => $product->id],
                    ['path' => $dest]
                );
            }

            $createdProducts[] = $product;
        }

        if (Comment::count() === 0 && count($createdProducts) > 0) {
            Comment::create([
                'customer_id' => $customer->id,
                'product_id' => $createdProducts[0]->id,
                'body' => 'کیفیت ترمزگیری عالی و کاملاً بی‌صدا، ارسال خیلی سریع بود.',
            ]);
            Comment::create([
                'customer_id' => $customer->id,
                'product_id' => $createdProducts[1]->id,
                'body' => 'کلاچ خیلی نرم شد، بسته‌بندی و هولوگرام اصالت کامل بود.',
            ]);
        }

        if (Order::where('customer_id', $customer->id)->count() === 0 && count($createdProducts) >= 2) {
            Order::create([
                'customer_id' => $customer->id,
                'product_id' => $createdProducts[0]->id,
            ]);
            Order::create([
                'customer_id' => $customer->id,
                'product_id' => $createdProducts[4]->id,
            ]);
        }
    }
}
