<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\ProductDiscount;
use App\Services\ProductPricing;
use Tests\TestCase;

class MartProductPricingTest extends TestCase
{
    private function product(?ProductDiscount $discount): Product
    {
        $product = new Product(['price' => 20000]);
        $product->setRelation('discount', $discount);
        return $product;
    }

    public function test_price_without_discount(): void
    {
        $pricing = new ProductPricing();
        $product = $this->product(null);
        $this->assertSame(20000.0, $pricing->finalPrice($product));
        $this->assertSame(0, $pricing->discountPercentage($product));
    }

    public function test_active_discount_reduces_price(): void
    {
        $product = $this->product(new ProductDiscount([
            'percentage' => 30, 'is_active' => true,
            'starts_at' => now()->subDay(), 'ends_at' => now()->addDay(),
        ]));
        $pricing = new ProductPricing();
        $this->assertSame(14000.0, $pricing->finalPrice($product));
        $this->assertSame(6000.0, $pricing->discountAmount($product));
    }

    public function test_future_discount_is_not_applied(): void
    {
        $product = $this->product(new ProductDiscount([
            'percentage' => 30, 'is_active' => true, 'starts_at' => now()->addDay(),
        ]));
        $this->assertSame(20000.0, (new ProductPricing())->finalPrice($product));
    }

    public function test_expired_discount_is_not_applied(): void
    {
        $product = $this->product(new ProductDiscount([
            'percentage' => 30, 'is_active' => true, 'ends_at' => now()->subDay(),
        ]));
        $this->assertSame(20000.0, (new ProductPricing())->finalPrice($product));
    }

    public function test_invalid_percentage_is_not_applied(): void
    {
        $product = $this->product(new ProductDiscount([
            'percentage' => 95, 'is_active' => true,
        ]));
        $this->assertSame(0, (new ProductPricing())->discountPercentage($product));
    }

    public function test_disabled_discount_is_not_applied(): void
    {
        $product = $this->product(new ProductDiscount([
            'percentage' => 30, 'is_active' => false,
        ]));
        $this->assertSame(20000.0, (new ProductPricing())->finalPrice($product));
    }
}
