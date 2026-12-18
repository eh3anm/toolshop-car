<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Purchasehistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ToolshopTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_landing_page_and_register(): void
    {
        $this->get('/')->assertStatus(200);

        $response = $this->post('/register', [
            'first_name' => 'علی',
            'last_name' => 'رضایی',
            'email' => 'ali@example.com',
            'password' => 'Secret1234!',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ali@example.com']);
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $user = User::create([
            'first_name' => 'سارا',
            'last_name' => 'محمدی',
            'email' => 'sara@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'customer',
        ]);

        $this->actingAs($user)->get('/add-product')->assertStatus(403);
        $this->actingAs($user)->get('/ban-list')->assertStatus(403);
        $this->actingAs($user)->post('/add-brand', ['name' => 'Bosch'])->assertStatus(403);
        $this->actingAs($user)->post('/add-category', ['name' => 'Brakes'])->assertStatus(403);
    }

    public function test_user_cannot_edit_another_users_profile(): void
    {
        $userA = User::create([
            'first_name' => 'UserA',
            'last_name' => 'Test',
            'email' => 'a@example.com',
            'password' => Hash::make('Password123!'),
        ]);
        $userB = User::create([
            'first_name' => 'UserB',
            'last_name' => 'Test',
            'email' => 'b@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        $this->actingAs($userA)
            ->put("/user-information/user/{$userB->id}", ['first_name' => 'Hacked'])
            ->assertStatus(403);
    }

    public function test_customer_can_browse_add_to_cart_and_checkout(): void
    {
        $adminUser = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@example.com',
            'password' => Hash::make('Admin1234!'),
            'role' => 'admin',
        ]);
        $admin = Admin::create([
            'user_id' => $adminUser->id,
            'national_code' => '0013542419',
            'information' => 'Store Admin',
            'age' => '30',
        ]);

        $customerUser = User::create([
            'first_name' => 'Customer',
            'last_name' => 'User',
            'email' => 'cust@example.com',
            'password' => Hash::make('Customer1234!'),
            'role' => 'customer',
        ]);
        $customer = Customer::create(['user_id' => $customerUser->id]);

        $brand = Brand::create(['name' => 'Bosch']);
        $category = Category::create(['name' => 'Brakes']);
        $product = Product::create([
            'admin_id' => $admin->id,
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'title' => 'Ceramic Brake Pads',
            'information' => 'High performance pads',
            'value' => '1500000',
            'vehicle' => 'Peugeot 206',
        ]);

        $this->actingAs($customerUser)
            ->get('/all-productions')
            ->assertStatus(200)
            ->assertSee('Ceramic Brake Pads');

        $this->actingAs($customerUser)
            ->post("/add-to-order/product/{$product->id}")
            ->assertRedirect('/shopping-cart');

        $this->assertEquals(1, Order::where('customer_id', $customer->id)->count());

        $this->actingAs($customerUser)
            ->post('/buy-cart')
            ->assertRedirect('/');

        $this->assertEquals(0, Order::where('customer_id', $customer->id)->count());
        $this->assertEquals(1, Purchasehistory::where('customer_id', $customer->id)->count());
    }
}
