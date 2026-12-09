<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesMartFixtures;
use Tests\TestCase;

class MartCartTest extends TestCase
{
    use RefreshDatabase, CreatesMartFixtures;

    public function test_guest_cannot_access_cart(): void
    {
        $this->get(route('cart.index'))->assertRedirect(route('login'));
    }

    public function test_add_product_stores_quantity_for_customer(): void
    {
        $user = $this->customer();
        $product = $this->product();
        $this->actingAs($user)->postJson(route('cart.add'), [
            'product_id' => $product->id, 'quantity' => 2,
        ])->assertOk()->assertJson(['success' => true, 'cart_count' => 2]);
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 2,
        ]);
    }

    public function test_repeated_add_merges_quantity(): void
    {
        $this->actingAs($this->customer());
        $product = $this->product();
        $payload = ['product_id' => $product->id, 'quantity' => 2];
        $this->postJson(route('cart.add'), $payload)->assertOk();
        $this->postJson(route('cart.add'), $payload)->assertOk()->assertJson(['cart_count' => 4]);
        $this->assertDatabaseCount('cart_items', 1);
    }

    public function test_add_rejects_quantity_above_stock(): void
    {
        $this->actingAs($this->customer());
        $product = $this->product();
        $this->postJson(route('cart.add'), [
            'product_id' => $product->id, 'quantity' => 6,
        ])->assertUnprocessable()->assertJsonValidationErrors('stock');
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_add_rejects_zero_quantity(): void
    {
        $this->actingAs($this->customer());
        $product = $this->product();
        $this->postJson(route('cart.add'), [
            'product_id' => $product->id, 'quantity' => 0,
        ])->assertUnprocessable()->assertJsonValidationErrors('quantity');
    }

    public function test_update_and_remove_product(): void
    {
        $this->actingAs($this->customer());
        $product = $this->product();
        $this->postJson(route('cart.add'), [
            'product_id' => $product->id, 'quantity' => 1,
        ])->assertOk();
        $this->patchJson(route('cart.update'), [
            'quantities' => [$product->id => 3],
        ])->assertOk()->assertJson(['cart_count' => 3]);
        $this->deleteJson(route('cart.remove', $product))->assertOk()
            ->assertJson(['cart_count' => 0]);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_cart_is_isolated_between_accounts(): void
    {
        $first = $this->customer();
        $second = $this->customer();
        $product = $this->product();
        $this->actingAs($first)->postJson(route('cart.add'), [
            'product_id' => $product->id, 'quantity' => 2,
        ])->assertOk();
        $this->actingAs($second)->deleteJson(route('cart.remove', $product))
            ->assertOk()->assertJson(['cart_count' => 0]);
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $first->id, 'product_id' => $product->id, 'quantity' => 2,
        ]);
    }

    public function test_seller_cannot_buy_own_product(): void
    {
        $seller = $this->customer('seller');
        $product = $this->product(['seller_id' => $seller->id]);
        $this->actingAs($seller)->postJson(route('cart.add'), [
            'product_id' => $product->id, 'quantity' => 1,
        ])->assertUnprocessable()->assertJson(['success' => false]);
        $this->assertDatabaseCount('cart_items', 0);
    }
}
