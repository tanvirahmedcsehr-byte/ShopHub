<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = Catalog::categories();
        $photos = Catalog::photos();
        $expected = collect($definitions)->sum(fn (array $category) => count($category['products']));

        if (count($photos) !== $expected) {
            throw new RuntimeException("Catalog photo pool ({$expected} products) does not match ".count($photos).' photos.');
        }

        $fetcher = new ProductImageFetcher;
        $prepared = [];
        $photoIndex = 0;
        $categoryIndex = 0;
        $imageJobs = [];

        foreach ($definitions as $categoryName => $category) {
            foreach ($category['products'] as $product) {
                $imageJobs[] = [
                    'slug' => Str::slug($product['name']),
                    'photo' => $photos[$photoIndex],
                    'name' => $product['name'],
                    'fallback' => 10 + $photoIndex,
                ];
                $photoIndex++;
            }
        }

        $images = $fetcher->fetchAll($imageJobs);

        foreach ($definitions as $categoryName => $category) {
            $categorySlug = Str::slug($categoryName);

            foreach ($category['products'] as $index => $product) {
                $slug = Str::slug($product['name']);
                $image = $images[$slug];

                $prepared[] = [
                    'category_slug' => $categorySlug,
                    'slug' => $slug,
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'compare_price' => $product['compare_price'],
                    'stock' => $product['stock'],
                    'image' => $image,
                    'is_active' => $product['is_active'],
                    'created_at' => now()->subDays(($index * 6) + $categoryIndex)->startOfMinute(),
                    'review_weight' => $index,
                ];
            }

            $categoryIndex++;
        }

        $reviewers = $this->reviewers();

        DB::transaction(function () use ($prepared, $reviewers) {
            $slugs = [];

            foreach ($prepared as $row) {
                $category = Category::query()->where('slug', $row['category_slug'])->first();

                if (! $category) {
                    throw new RuntimeException('Missing category '.$row['category_slug'].'. Run CategorySeeder first.');
                }

                $product = Product::query()->firstOrNew(['slug' => $row['slug']]);
                $product->fill([
                    'category_id' => $category->id,
                    'name' => $row['name'],
                    'description' => $row['description'],
                    'price' => $row['price'],
                    'compare_price' => $row['compare_price'],
                    'stock' => $row['stock'],
                    'image' => $row['image'],
                    'is_active' => $row['is_active'],
                ]);
                $product->created_at = $row['created_at'];
                $product->updated_at = $row['created_at'];
                $product->save();

                $slugs[] = $product->slug;
                $this->seedReviews($product, $reviewers, $row['review_weight']);
            }

            Product::query()->whereNotIn('slug', $slugs)->delete();
        });
    }

    /**
     * @return array<int, User>
     */
    private function reviewers(): array
    {
        $people = [
            'customer@shophub.test' => 'Demo Customer',
            'nusrat@shophub.test' => 'Nusrat Jahan',
            'imran@shophub.test' => 'Imran Hossain',
        ];

        $users = [];

        foreach ($people as $email => $name) {
            $users[] = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => 'password',
                    'role' => 'customer',
                    'email_verified_at' => now(),
                ],
            );
        }

        return $users;
    }

    /**
     * @param  array<int, User>  $reviewers
     */
    private function seedReviews(Product $product, array $reviewers, int $index): void
    {
        if ($index > 5 || ! $product->is_active) {
            return;
        }

        $count = match ($index) {
            0 => 3,
            1 => 2,
            default => 1,
        };

        $comments = [
            'Quality matches what I expected, and delivery inside Dhaka was quick.',
            'Packed well and fresh. I would order this again.',
            'Good value for the price. The product looked exactly like the photo.',
        ];

        foreach (array_slice($reviewers, 0, $count) as $offset => $user) {
            Review::query()->updateOrCreate(
                [
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                ],
                [
                    'rating' => $index === 0 ? 5 : 4,
                    'comment' => $comments[$offset],
                    'is_approved' => true,
                ],
            );
        }
    }
}
