<?php

namespace Tests\Feature;

use App\Models\BankSampah;
use App\Models\BankSampahOperatingHour;
use App\Models\Classification;
use App\Models\MarketplaceOrder;
use App\Models\MarketplaceProduct;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseErdSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_six_erd_tables_have_expected_columns_and_no_unused_activity_logs_table(): void
    {
        $this->assertFalse(Schema::hasTable('activity_logs'));

        $expectedTables = [
            'users' => [
                'id',
                'bank_sampah_id',
                'name',
                'email',
                'email_verified_at',
                'password',
                'remember_token',
                'role',
                'avatar',
                'created_at',
                'updated_at',
            ],
            'classifications' => [
                'id',
                'user_id',
                'image',
                'category',
                'confidence',
                'recommendation',
                'created_at',
                'updated_at',
            ],
            'bank_sampahs' => [
                'id',
                'name',
                'address',
                'latitude',
                'longitude',
                'whatsapp',
                'status',
                'waste_type',
                'qris_image',
                'created_at',
                'updated_at',
            ],
            'bank_sampah_operating_hours' => [
                'id',
                'bank_sampah_id',
                'day',
                'open_time',
                'close_time',
                'is_closed',
                'is_24_hours',
                'is_unknown',
                'created_at',
                'updated_at',
            ],
            'marketplace_products' => [
                'id',
                'bank_sampah_id',
                'name',
                'description',
                'price',
                'image',
                'category',
                'stock',
                'status',
                'created_at',
                'updated_at',
            ],
            'marketplace_orders' => [
                'id',
                'user_id',
                'marketplace_product_id',
                'customer_name',
                'customer_phone',
                'shipping_address',
                'quantity',
                'unit_price',
                'total_price',
                'status',
                'payment_proof',
                'created_at',
                'updated_at',
            ],
        ];

        foreach ($expectedTables as $table => $columns) {
            $this->assertTrue(Schema::hasTable($table), "Missing ERD table: {$table}");
            $this->assertTrue(
                Schema::hasColumns($table, $columns),
                "Missing expected ERD columns in table: {$table}"
            );
        }
    }

    public function test_erd_eloquent_relationships_connect_all_six_entities(): void
    {
        $bank = BankSampah::create([
            'name' => 'Bank Sampah Induk Surabaya',
            'address' => 'Jl. Raya Menur No. 31A, Surabaya',
            'latitude' => -7.2797,
            'longitude' => 112.7621,
            'whatsapp' => '081234567890',
            'status' => 'Buka',
            'waste_type' => 'Anorganik',
            'qris_image' => 'qris/sample.png',
        ]);

        $hour = BankSampahOperatingHour::create([
            'bank_sampah_id' => $bank->id,
            'day' => 'senin',
            'open_time' => '08:00',
            'close_time' => '16:00',
            'is_closed' => false,
            'is_24_hours' => false,
            'is_unknown' => false,
        ]);

        $adminUser = User::factory()->create([
            'bank_sampah_id' => $bank->id,
            'role' => 'admin_bank_sampah',
        ]);

        $member = User::factory()->create();

        $classification = Classification::create([
            'user_id' => $member->id,
            'image' => 'scans/sample.jpg',
            'category' => 'anorganik',
            'confidence' => 92.5,
            'recommendation' => 'Bilas botol plastik sebelum disetor.',
        ]);

        $product = MarketplaceProduct::create([
            'bank_sampah_id' => $bank->id,
            'name' => 'Tas Belanja Daur Ulang',
            'description' => 'Tas belanja dari olahan plastik bersih.',
            'price' => 75000,
            'image' => 'marketplace/tas.jpg',
            'category' => 'Fashion',
            'stock' => 12,
            'status' => 'Tersedia',
        ]);

        $order = MarketplaceOrder::create([
            'user_id' => $member->id,
            'marketplace_product_id' => $product->id,
            'customer_name' => $member->name,
            'customer_phone' => '081298765432',
            'shipping_address' => 'Jl. Ketintang Baru, Surabaya',
            'quantity' => 2,
            'unit_price' => 75000,
            'total_price' => 150000,
            'status' => 'Menunggu verifikasi pembayaran',
            'payment_proof' => 'payment-proofs/sample.png',
        ]);

        $this->assertTrue($bank->operatingHours->contains($hour));
        $this->assertTrue($bank->users->contains($adminUser));
        $this->assertTrue($bank->marketplaceProducts->contains($product));
        $this->assertTrue($adminUser->bankSampah->is($bank));
        $this->assertTrue($member->classifications->contains($classification));
        $this->assertTrue($member->marketplaceOrders->contains($order));
        $this->assertTrue($order->product->is($product));
        $this->assertTrue($order->user->is($member));
    }
}
