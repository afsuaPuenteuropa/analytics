<?php

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\ExceptionLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed();
});

test('full product funnel tracks every step from catalog to purchase and cancellation', function (): void {
    $customer = User::query()->where('email', 'customer@novastore.test')->firstOrFail();
    $product = Product::query()->where('is_active', true)->where('stock', '>=', 4)->firstOrFail();
    $secondProduct = Product::query()
        ->where('is_active', true)
        ->where('stock', '>=', 2)
        ->whereKeyNot($product->id)
        ->firstOrFail();

    Analytic::query()->delete();

    $this->actingAs($customer);

    $this->get('/')->assertOk();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_PAGE_VIEWED,
        'user_id' => $customer->id,
    ]);

    $this->get('/products')->assertOk();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_CATALOG_VIEWED,
        'user_id' => $customer->id,
    ]);

    $this->get('/products?q='.urlencode($product->artist))->assertOk();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_CATALOG_SEARCHED,
        'user_id' => $customer->id,
    ]);

    $this->get('/products/'.$product->slug)->assertOk();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_PRODUCT_VIEWED,
        'user_id' => $customer->id,
        'product_id' => $product->id,
    ]);

    $this->post('/cart/'.$product->slug, ['quantity' => 1])->assertRedirect();
    $this->post('/cart/'.$secondProduct->slug, ['quantity' => 1])->assertRedirect();

    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_CART_ITEM_ADDED,
        'user_id' => $customer->id,
        'product_id' => $product->id,
    ]);

    $this->get('/cart')->assertOk();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_CART_VIEWED,
        'user_id' => $customer->id,
        'product_id' => $product->id,
    ]);

    $cart = Cart::forUser($customer);
    $firstItem = $cart->items()->where('product_id', $product->id)->firstOrFail();
    $secondItem = $cart->items()->where('product_id', $secondProduct->id)->firstOrFail();

    $this->patch('/cart/items/'.$firstItem->id, ['quantity' => 2])->assertRedirect();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_CART_QUANTITY_UPDATED,
        'user_id' => $customer->id,
        'product_id' => $product->id,
    ]);

    $this->delete('/cart/items/'.$secondItem->id)->assertRedirect();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_CART_ITEM_REMOVED,
        'user_id' => $customer->id,
        'product_id' => $secondProduct->id,
    ]);

    $this->get('/checkout')->assertOk();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_CHECKOUT_STARTED,
        'user_id' => $customer->id,
        'product_id' => $product->id,
    ]);

    $this->post('/checkout', [
        'shipping_name' => 'Jamie Customer',
        'shipping_email' => 'customer@novastore.test',
        'shipping_address' => 'Calle Mayor 12',
        'shipping_city' => 'Madrid',
        'shipping_postal_code' => '28001',
        'shipping_country' => 'España',
        'notes' => 'Entregar por la tarde',
    ])->assertRedirect();

    $order = Order::query()
        ->where('user_id', $customer->id)
        ->latest('id')
        ->firstOrFail();

    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_ORDER_PLACED,
        'user_id' => $customer->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
    ]);

    $this->get('/orders/'.$order->number)->assertOk();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_ORDER_VIEWED,
        'user_id' => $customer->id,
        'order_id' => $order->id,
    ]);

    $this->post('/orders/'.$order->number.'/cancel')->assertRedirect();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_ORDER_CANCELLED,
        'user_id' => $customer->id,
        'order_id' => $order->id,
    ]);
});

test('user lifecycle events are recorded in analytics', function (): void {
    Analytic::query()->delete();

    $this->post(route('register.store'), [
        'name' => 'Lucía Vinilo',
        'email' => 'lucia@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect();

    $user = User::query()->where('email', 'lucia@example.com')->firstOrFail();
    $user->forceFill(['email_verified_at' => now()])->save();

    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_USER_REGISTERED,
        'user_id' => $user->id,
    ]);

    $this->post(route('logout'))->assertRedirect();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_USER_LOGOUT,
        'user_id' => $user->id,
    ]);

    $this->post(route('login.store'), [
        'email' => 'lucia@example.com',
        'password' => 'password',
    ])->assertRedirect();
    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_USER_LOGIN,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Lucía Editada',
            'email' => 'lucia@example.com',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_USER_UPDATED,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->delete(route('profile.destroy'), [
            'password' => 'password',
        ])
        ->assertRedirect(route('home'));

    $this->assertDatabaseHas('analytics', [
        'key' => Analytic::KEY_USER_DELETED,
    ]);
});

test('reportable application exceptions are persisted while validation and 404 exceptions are skipped', function (): void {
    report(new RuntimeException('Error de prueba del recorrido.'));

    $this->assertDatabaseHas('exception_logs', [
        'type' => RuntimeException::class,
        'message' => 'Error de prueba del recorrido.',
    ]);

    $beforeCount = ExceptionLog::query()->count();

    report(ValidationException::withMessages(['email' => 'Invalid']));
    report(new NotFoundHttpException('Missing'));

    expect(ExceptionLog::query()->count())->toBe($beforeCount);
});

test('filament store statistics page renders for admins and rejects regular customers', function (): void {
    $admin = User::query()->where('email', 'admin@admin.es')->firstOrFail();
    $customer = User::query()->where('email', 'customer@novastore.test')->firstOrFail();

    $this->actingAs($customer)
        ->get('/admin/estadisticas')
        ->assertForbidden();

    $this->actingAs($admin)
        ->get('/admin/estadisticas')
        ->assertOk();
});

test('orders and analytics only reference discs that are still on sale', function (): void {
    $activeIds = Product::query()->where('is_active', true)->pluck('id');

    expect($activeIds)->not->toBeEmpty();

    expect(OrderItem::query()->whereNotIn('product_id', $activeIds)->count())->toBe(0)
        ->and(Analytic::query()->whereNotNull('product_id')->whereNotIn('product_id', $activeIds)->count())->toBe(0);
});
