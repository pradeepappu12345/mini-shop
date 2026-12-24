<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    private function product(string $name = 'Mug', int $price = 24900): Product
    {
        return Product::create(['name' => $name, 'description' => 'Test item', 'price_paise' => $price]);
    }

    public function test_home_lists_products(): void
    {
        $this->product();
        $this->get('/')->assertOk()->assertSee('Mug')->assertSee('₹249.00');
    }

    public function test_home_product_card_keeps_details_and_add_to_cart(): void
    {
        $product = $this->product();
        $this->get('/')->assertOk()
            ->assertSee('class="product-card"', false)
            ->assertSee('Test item')
            ->assertSee('₹249.00')
            ->assertSee(route('cart.add', $product), false)
            ->assertSee('Add Mug to cart');
    }

    public function test_home_heading_is_products_items(): void
    {
        $this->get('/')->assertOk()->assertSee('<h1>Products Items</h1>', false);
    }

    public function test_home_shows_welcome_heading(): void
    {
        $this->get('/')->assertOk()->assertSee('<h2>Welcome to Mini Shop Pradeep</h2>', false);
    }

    public function test_header_shows_shop_name(): void
    {
        config(['app.name' => 'Mini Shop Pradeep']);
        $this->get('/')->assertSee('<a class="brand" href="'.route('home').'">Mini Shop Pradeep</a>', false);
    }

    public function test_footer_says_this_is_a_trial_site(): void
    {
        $this->get('/')->assertSee('© 2026 Mini Shop Pradeep. Trial site: orders are not real and no payment is taken.');
    }

    public function test_add_to_cart_button_is_pink(): void
    {
        $this->product();
        $this->get('/')->assertSee('class="add-to-cart"', false);
        $this->assertStringContainsString('.add-to-cart { background: #db2777; }', file_get_contents(public_path('css/shop.css')));
    }

    public function test_home_shows_sliders_and_category_banners(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('data-slider', false)
            ->assertSee('aria-label="Featured offers"', false)
            ->assertSee('aria-label="Promotions"', false)
            ->assertSee('Shop by category')
            ->assertSee('data-prev', false)
            ->assertSee('data-dot="2"', false)
            ->assertSee('js/slider.js', false);
        $this->assertFileExists(public_path('js/slider.js'));
    }

    public function test_product_card_shows_photo_or_letter_fallback(): void
    {
        $this->product('Mug')->update(['image_url' => 'https://images.unsplash.com/photo-1?w=800']);
        $this->product('Lamp');
        $this->get('/')->assertOk()
            ->assertSee('<img src="https://images.unsplash.com/photo-1?w=800" alt="Mug"', false)
            ->assertSee('<span aria-hidden="true">L</span>', false);
    }

    public function test_seeder_gives_every_product_a_photo(): void
    {
        $this->seed();
        $this->assertSame(0, Product::whereNull('image_url')->count());
    }

    public function test_customer_can_register(): void
    {
        $this->post('/register', ['name' => 'Asha', 'email' => 'asha@example.com', 'password' => 'secret-pass', 'password_confirmation' => 'secret-pass'])
            ->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'asha@example.com']);
    }

    public function test_customer_can_log_in_and_out(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_cart_adds_and_removes_products(): void
    {
        $mug = $this->product();
        $this->post("/cart/{$mug->id}");
        $this->post("/cart/{$mug->id}");
        $this->get('/cart')->assertSee('Mug')->assertSee('₹498.00');
        $this->delete("/cart/{$mug->id}");
        $this->get('/cart')->assertSee('Your cart is empty');
    }

    public function test_cart_quantity_is_limited(): void
    {
        $mug = $this->product();
        $this->withSession(['cart' => [$mug->id => Cart::MAX_QUANTITY]])->post("/cart/{$mug->id}")
            ->assertSessionHas("cart.{$mug->id}", Cart::MAX_QUANTITY);
    }

    public function test_guest_is_sent_to_login_at_checkout(): void
    {
        $this->get('/checkout')->assertRedirect('/login');
        $this->post('/checkout', ['address' => 'x'])->assertRedirect('/login');
    }

    public function test_checkout_saves_order_and_empties_cart(): void
    {
        $user = User::factory()->create();
        $mug = $this->product();
        $lamp = $this->product('Lamp', 100000);

        $this->actingAs($user)->withSession(['cart' => [$mug->id => 2, $lamp->id => 1]])
            ->post('/checkout', ['address' => '1 Test Street'])
            ->assertRedirect('/orders')->assertSessionMissing('cart');

        $order = $user->orders()->sole();
        $this->assertSame(149800, $order->total_paise);
        $this->assertCount(2, $order->items);
        $mug->update(['price_paise' => 1]);
        $this->assertDatabaseHas('order_items', ['product_name' => 'Mug', 'price_paise' => 24900, 'quantity' => 2]);
    }

    public function test_checkout_needs_an_address_and_a_cart(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/checkout', ['address' => '1 Test Street'])->assertRedirect('/cart');
        $this->withSession(['cart' => [$this->product()->id => 1]])->post('/checkout')->assertSessionHasErrors('address');
        $this->assertSame(0, Order::count());
    }

    public function test_customer_sees_only_their_own_orders(): void
    {
        [$mine, $other] = User::factory(2)->create();
        $mine->orders()->create(['address' => 'a', 'total_paise' => 11100]);
        $other->orders()->create(['address' => 'b', 'total_paise' => 22200]);
        $this->actingAs($mine)->get('/orders')->assertSee('₹111.00')->assertDontSee('₹222.00');
    }

    public function test_seeder_can_run_twice(): void
    {
        $this->seed();
        $this->seed();
        $this->assertSame(6, Product::count());
    }
}
