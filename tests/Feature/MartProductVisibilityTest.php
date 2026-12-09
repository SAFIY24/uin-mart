<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesMartFixtures;
use Tests\TestCase;

class MartProductVisibilityTest extends TestCase
{
    use RefreshDatabase, CreatesMartFixtures;

    public function test_inactive_product_returns_not_found(): void
    {
        $product = $this->product(['status' => 'inactive']);
        $this->actingAs($this->customer())->get(route('products.show', $product))->assertNotFound();
    }

    public function test_pending_product_returns_not_found(): void
    {
        $product = $this->product(['approval_status' => 'pending']);
        $this->actingAs($this->customer())->get(route('products.show', $product))->assertNotFound();
    }

    public function test_unapproved_seller_product_returns_not_found(): void
    {
        $seller = $this->customer('seller');
        $product = $this->product(['seller_id' => $seller->id]);
        $this->actingAs($this->customer())->get(route('products.show', $product))->assertNotFound();
    }

    public function test_inactive_product_cannot_be_added_to_cart(): void
    {
        $product = $this->product(['status' => 'inactive']);
        $this->actingAs($this->customer())->postJson(route('cart.add'), [
            'product_id' => $product->id, 'quantity' => 1,
        ])->assertNotFound();
        $this->assertDatabaseCount('cart_items', 0);
    }
}
