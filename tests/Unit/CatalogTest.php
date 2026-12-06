<?php

namespace Tests\Unit;

use Database\Seeders\Catalog;
use Illuminate\Support\Str;
use PHPUnit\Framework\TestCase;

class CatalogTest extends TestCase
{
    public function test_catalog_has_the_required_spread_of_products_and_stock(): void
    {
        $categories = Catalog::categories();
        $photos = Catalog::photos();

        $this->assertCount(6, $categories);

        $names = [];
        $slugs = [];
        $total = 0;

        foreach ($categories as $name => $category) {
            $products = $category['products'];
            $count = count($products);
            $total += $count;

            $this->assertGreaterThanOrEqual(20, $count, $name);
            $this->assertLessThanOrEqual(25, $count, $name);

            $in = 0;
            $low = 0;
            $out = 0;

            foreach ($products as $product) {
                $this->assertNotContains($product['name'], $names);
                $names[] = $product['name'];

                $slug = Str::slug($product['name']);
                $this->assertNotContains($slug, $slugs);
                $slugs[] = $slug;

                $this->assertNotSame('', trim($product['description']));
                $this->assertGreaterThan(0, $product['price']);

                if ($product['compare_price'] !== null) {
                    $this->assertGreaterThan($product['price'], $product['compare_price']);
                }

                if ($product['stock'] === 0) {
                    $out++;
                    $this->assertTrue($product['is_active'], $product['name'].' should stay visible when out of stock');
                } elseif ($product['stock'] <= 5) {
                    $low++;
                } else {
                    $in++;
                }
            }

            $this->assertGreaterThanOrEqual(2, $out, $name.' out of stock');
            $this->assertGreaterThanOrEqual(2, $low, $name.' low stock');
            $this->assertGreaterThanOrEqual(0.70, $in / $count, $name.' in stock ratio');
            $this->assertLessThanOrEqual(0.80, $in / $count, $name.' in stock ratio');
        }

        $this->assertGreaterThanOrEqual(120, $total);
        $this->assertLessThanOrEqual(150, $total);
        $this->assertCount($total, $photos);
        $this->assertCount($total, array_unique($photos));
    }
}
