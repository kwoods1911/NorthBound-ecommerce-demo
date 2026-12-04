<?php

use App\Models\Order;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('redirects guests to login for both order history routes', function () {
    $order = Order::factory()->create();

    $this->get('/account/orders')->assertRedirect('/login');
    $this->get("/account/orders/{$order->order_number}")->assertRedirect('/login');
});

it('lists only the signed-in user\'s own orders, newest first', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $older = Order::factory()->for($user)->create(['created_at' => now()->subDay()]);
    $newer = Order::factory()->for($user)->create(['created_at' => now()]);
    Order::factory()->for($other)->create();

    $this->actingAs($user)
        ->get('/account/orders')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('account/orders/Index')
            ->has('orders.data', 2)
            ->where('orders.data.0.orderNumber', $newer->order_number)
            ->where('orders.data.1.orderNumber', $older->order_number)
        );
});

it('paginates order history at 10 per page', function () {
    $user = User::factory()->create();
    Order::factory(11)->for($user)->create();

    $this->actingAs($user)
        ->get('/account/orders')
        ->assertInertia(fn (Assert $page) => $page
            ->has('orders.data', 10)
            ->where('orders.meta.last_page', 2)
        );

    $this->actingAs($user)
        ->get('/account/orders?page=2')
        ->assertInertia(fn (Assert $page) => $page->has('orders.data', 1));
});

it('shows an order\'s items and shipping address to its owner', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->create();

    $this->actingAs($user)
        ->get("/account/orders/{$order->order_number}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('account/orders/Show')
            ->where('order.orderNumber', $order->order_number)
            ->has('order.shipping')
            ->has('order.items')
        );
});

it('denies viewing another user\'s order', function () {
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    $order = Order::factory()->for($owner)->create();

    $this->actingAs($viewer)
        ->get("/account/orders/{$order->order_number}")
        ->assertForbidden();
});

it('denies viewing a guest order', function () {
    $viewer = User::factory()->create();
    $order = Order::factory()->guest()->create();

    $this->actingAs($viewer)
        ->get("/account/orders/{$order->order_number}")
        ->assertForbidden();
});
