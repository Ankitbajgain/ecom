<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\CustomerAddress;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Store Admin',
            'email' => 'admin@ecom.test',
            'role' => UserRole::Admin,
        ]);

        $manager = User::factory()->create([
            'name' => 'Catalog Manager',
            'email' => 'manager@ecom.test',
            'role' => UserRole::Manager,
        ]);

        User::factory()->create([
            'name' => 'Support Agent',
            'email' => 'support@ecom.test',
            'role' => UserRole::Support,
        ]);

        $customer = User::factory()->create([
            'name' => 'Sample Customer',
            'email' => 'customer@ecom.test',
            'role' => UserRole::Customer,
        ]);

        $audioBrand = Brand::query()->create([
            'name' => 'Northstar Audio',
            'slug' => 'northstar-audio',
            'description' => 'Studio-grade listening gear built for long-form comfort.',
            'is_featured' => true,
        ]);

        $carryBrand = Brand::query()->create([
            'name' => 'Forma Carry',
            'slug' => 'forma-carry',
            'description' => 'Travel accessories and structured daily carry essentials.',
            'is_featured' => true,
        ]);

        $electronics = Category::query()->create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Connected devices and premium everyday tech.',
            'seo_title' => 'Premium electronics and audio gear',
            'seo_description' => 'Premium electronics and audio gear.',
        ]);

        $audio = Category::query()->create([
            'parent_id' => $electronics->id,
            'name' => 'Audio',
            'slug' => 'audio',
            'description' => 'Headphones, speakers, and personal listening devices.',
            'seo_title' => 'Headphones and audio products',
            'seo_description' => 'Headphones and audio products.',
        ]);

        $bags = Category::query()->create([
            'name' => 'Bags',
            'slug' => 'bags',
            'description' => 'Structured carry options for commuting and travel.',
            'seo_title' => 'Travel and daily carry bags',
            'seo_description' => 'Travel and daily carry bags.',
        ]);

        $headphones = Product::query()->create([
            'category_id' => $audio->id,
            'brand_id' => $audioBrand->id,
            'name' => 'Northstar A7 Wireless Headphones',
            'slug' => 'northstar-a7-wireless-headphones',
            'sku' => 'NSA7-WH',
            'short_description' => 'Adaptive noise cancellation with 40-hour battery life.',
            'description' => 'A premium over-ear headphone tuned for travel and focus.',
            'seo_title' => 'Northstar A7 Wireless Headphones',
            'seo_description' => 'Adaptive noise cancellation with long battery life.',
            'status' => ProductStatus::Active,
            'is_available' => true,
            'is_featured' => true,
            'base_price' => 249,
            'compare_at_price' => 299,
            'currency' => 'USD',
            'rating' => 4.8,
            'review_count' => 126,
            'stock_quantity' => 34,
        ]);

        $headphones->variants()->createMany([
            [
                'name' => 'Midnight / Standard Fit',
                'sku' => 'NSA7-MID-STD',
                'option_values' => ['color' => 'Midnight', 'size' => 'Standard'],
                'price' => 249,
                'compare_at_price' => 299,
                'stock_quantity' => 21,
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=80',
                'is_default' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Sand / Premium Leather',
                'sku' => 'NSA7-SND-PL',
                'option_values' => ['color' => 'Sand', 'material' => 'Premium leather'],
                'price' => 279,
                'compare_at_price' => 329,
                'stock_quantity' => 13,
                'image_url' => 'https://images.unsplash.com/photo-1518444065439-e933c06ce9cd?auto=format&fit=crop&w=1200&q=80',
                'is_default' => false,
                'is_available' => true,
            ],
        ]);

        $weekender = Product::query()->create([
            'category_id' => $bags->id,
            'brand_id' => $carryBrand->id,
            'name' => 'Forma Transit Weekender',
            'slug' => 'forma-transit-weekender',
            'sku' => 'FOR-TRN-WKD',
            'short_description' => 'A structured weekender with a padded laptop sleeve and shoe compartment.',
            'description' => 'Sized for short trips and carry-on compliance with weather-resistant construction.',
            'seo_title' => 'Forma Transit Weekender',
            'seo_description' => 'A structured weekender bag for commuting and travel.',
            'status' => ProductStatus::Active,
            'is_available' => true,
            'is_featured' => true,
            'base_price' => 189,
            'currency' => 'USD',
            'rating' => 4.6,
            'review_count' => 54,
            'stock_quantity' => 18,
        ]);

        $weekender->variants()->createMany([
            [
                'name' => 'Olive / 32L',
                'sku' => 'FOR-TRN-OLV-32',
                'option_values' => ['color' => 'Olive', 'size' => '32L'],
                'price' => 189,
                'stock_quantity' => 8,
                'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1200&q=80',
                'is_default' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Black / 32L',
                'sku' => 'FOR-TRN-BLK-32',
                'option_values' => ['color' => 'Black', 'size' => '32L'],
                'price' => 189,
                'stock_quantity' => 10,
                'image_url' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1200&q=80',
                'is_default' => false,
                'is_available' => true,
            ],
        ]);

        $address = CustomerAddress::query()->create([
            'user_id' => $customer->id,
            'label' => 'Home',
            'full_name' => $customer->name,
            'phone' => '+1 555 0100',
            'line_1' => '221 Market Street',
            'line_2' => 'Apt 8B',
            'city' => 'San Francisco',
            'state' => 'California',
            'postal_code' => '94105',
            'country_code' => 'US',
            'is_default' => true,
        ]);

        $cart = Cart::query()->create([
            'user_id' => $customer->id,
            'currency' => 'USD',
        ]);

        $cart->items()->create([
            'product_id' => $headphones->id,
            'product_variant_id' => $headphones->variants()->first()->id,
            'quantity' => 1,
            'unit_price' => 249,
        ]);

        $wishlist = Wishlist::query()->create([
            'user_id' => $customer->id,
            'share_token' => str()->random(32),
        ]);

        $wishlist->items()->create([
            'product_id' => $weekender->id,
        ]);

        $order = $customer->orders()->create([
            'customer_address_id' => $address->id,
            'order_number' => 'ECOM-SEED-0001',
            'status' => 'processing',
            'currency' => 'USD',
            'subtotal_amount' => 249,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'tax_amount' => 24.9,
            'total_amount' => 273.9,
            'notes' => 'Seeded sample order for dashboard reporting.',
        ]);

        $order->items()->create([
            'product_id' => $headphones->id,
            'product_variant_id' => $headphones->variants()->first()->id,
            'name' => $headphones->name,
            'sku' => 'NSA7-MID-STD',
            'quantity' => 1,
            'unit_price' => 249,
            'line_total' => 249,
        ]);

        OrderStatusHistory::query()->insert([
            [
                'order_id' => $order->id,
                'staff_user_id' => $admin->id,
                'from_status' => null,
                'to_status' => 'pending',
                'notes' => 'Order created from seed data.',
                'created_at' => now()->subHour(),
                'updated_at' => now()->subHour(),
            ],
            [
                'order_id' => $order->id,
                'staff_user_id' => $manager->id,
                'from_status' => 'pending',
                'to_status' => 'processing',
                'notes' => 'Picked by warehouse team.',
                'created_at' => now()->subMinutes(30),
                'updated_at' => now()->subMinutes(30),
            ],
        ]);
    }
}
