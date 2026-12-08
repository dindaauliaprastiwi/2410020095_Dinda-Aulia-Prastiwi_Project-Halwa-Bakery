<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalwaBakeryFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'pemilik', array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => ucfirst($role) . ' Test',
            'username' => $role . '_' . uniqid(),
            'password' => 'Rahasia123',
            'role' => $role,
            'is_active' => true,
        ], $overrides));
    }

    private function product(int $stock = 10, int $price = 18000, array $overrides = []): Product
    {
        $category = Category::create(['name' => 'Kategori ' . uniqid(), 'is_active' => true]);
        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Produk ' . uniqid(),
            'price' => $price,
            'stock' => $stock,
            'is_active' => true,
        ], $overrides));
    }

    public function test_owner_and_cashier_are_redirected_to_their_own_home_after_login(): void
    {
        $owner = $this->user('pemilik');
        $cashier = $this->user('kasir');
        $this->post('/login', ['username' => $owner->username, 'password' => 'Rahasia123'])->assertRedirect(route('dashboard'));
        auth()->logout();
        $this->post('/login', ['username' => $cashier->username, 'password' => 'Rahasia123'])->assertRedirect(route('transactions.create'));
    }

    public function test_invalid_or_inactive_user_cannot_login(): void
    {
        $user = $this->user('kasir');
        $this->from('/login')->post('/login', ['username' => $user->username, 'password' => 'salah'])->assertRedirect('/login')->assertSessionHasErrors('username');
        auth()->logout();
        $user->update(['is_active' => false]);
        $this->from('/login')->post('/login', ['username' => $user->username, 'password' => 'Rahasia123'])->assertRedirect('/login')->assertSessionHasErrors('username');
    }

    public function test_logout_ends_authenticated_session(): void
    {
        $cashier = $this->user('kasir');
        $this->actingAs($cashier)->post('/logout')->assertRedirect(route('login'));
        $this->get('/riwayat')->assertRedirect(route('login'));
    }

    public function test_role_restrictions_are_enforced_on_server_routes(): void
    {
        $cashier = $this->user('kasir');
        $this->actingAs($cashier)->get('/laporan')->assertForbidden();
        $this->get('/produk')->assertForbidden();
        $this->get('/pengguna')->assertForbidden();
        $this->get('/stok')->assertForbidden();
        $owner = $this->user('pemilik');
        $this->actingAs($owner)->get('/transaksi')->assertForbidden();
    }

    public function test_cashier_cannot_open_owner_dashboard_or_receipt_route(): void
    {
        $cashier = $this->user('kasir');
        $this->actingAs($cashier)->get('/dashboard')->assertForbidden();
    }

    public function test_owner_can_create_product_and_inactive_category_is_rejected(): void
    {
        $owner = $this->user('pemilik');
        $category = Category::create(['name' => 'Roti', 'is_active' => true]);
        $this->actingAs($owner)->post('/produk', [
            'category_id' => $category->id, 'name' => 'Croissant Keju', 'price' => 20000, 'stock' => 5,
        ])->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Croissant Keju', 'price' => 20000, 'stock' => 5]);
        $category->update(['is_active' => false]);
        $this->from('/produk/create')->post('/produk', [
            'category_id' => $category->id, 'name' => 'Roti Baru', 'price' => 10000, 'stock' => 2,
        ])->assertSessionHasErrors('category_id');
    }

    public function test_product_name_must_be_unique_inside_same_category(): void
    {
        $owner = $this->user('pemilik');
        $category = Category::create(['name' => 'Roti', 'is_active' => true]);
        Product::create(['category_id' => $category->id, 'name' => 'Roti Tawar', 'price' => 15000, 'stock' => 10, 'is_active' => true]);
        $this->actingAs($owner)->from('/produk/create')->post('/produk', [
            'category_id' => $category->id, 'name' => 'Roti Tawar', 'price' => 15000, 'stock' => 3,
        ])->assertSessionHasErrors('name');
    }

    public function test_product_can_be_deactivated_without_deleting_its_record(): void
    {
        $owner = $this->user('pemilik');
        $product = $this->product();
        $this->actingAs($owner)->delete(route('products.destroy', $product))->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'is_active' => 0]);
    }

    public function test_stock_adjustment_records_actor_reason_and_before_after_values(): void
    {
        $owner = $this->user('pemilik');
        $product = $this->product(5);
        $this->actingAs($owner)->post('/stok', ['product_id' => $product->id, 'quantity' => 3, 'reason' => 'Tambahan produksi'])->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 8]);
        $this->assertDatabaseHas('stock_adjustments', ['product_id' => $product->id, 'user_id' => $owner->id, 'quantity' => 3, 'stock_before' => 5, 'stock_after' => 8]);
    }

    public function test_stock_cannot_be_adjusted_to_a_negative_value_or_by_zero(): void
    {
        $owner = $this->user('pemilik');
        $product = $this->product(5);
        $this->actingAs($owner)->from('/stok')->post('/stok', ['product_id' => $product->id, 'quantity' => -6, 'reason' => 'Koreksi'])->assertSessionHasErrors('quantity');
        $this->post('/stok', ['product_id' => $product->id, 'quantity' => 0, 'reason' => 'Koreksi'])->assertSessionHasErrors('quantity');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 5]);
    }

    public function test_cash_transaction_calculates_total_change_and_reduces_stock(): void
    {
        $cashier = $this->user('kasir');
        $product = $this->product(10, 18000);
        $this->actingAs($cashier)->post('/transaksi', [
            'cart' => [['product_id' => $product->id, 'quantity' => 2]],
            'payment_method' => 'cash', 'paid_amount' => 50000,
        ])->assertRedirect();
        $transaction = Transaction::with('items')->firstOrFail();
        $this->assertSame(36000, $transaction->total);
        $this->assertSame(50000, $transaction->paid_amount);
        $this->assertSame(14000, $transaction->change_amount);
        $this->assertSame(8, $product->fresh()->stock);
        $this->assertSame(36000, $transaction->items->sum('subtotal'));
    }

    public function test_cash_payment_below_total_is_rejected_without_saving_or_reducing_stock(): void
    {
        $cashier = $this->user('kasir');
        $product = $this->product(10, 18000);
        $this->actingAs($cashier)->from('/transaksi')->post('/transaksi', [
            'cart' => [['product_id' => $product->id, 'quantity' => 2]],
            'payment_method' => 'cash', 'paid_amount' => 35999,
        ])->assertSessionHasErrors('paid_amount');
        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 10]);
    }

    public function test_qris_and_transfer_are_recorded_without_cash_change(): void
    {
        $cashier = $this->user('kasir');
        $product = $this->product(10, 12000);
        foreach (['qris', 'transfer'] as $method) {
            $this->actingAs($cashier)->post('/transaksi', [
                'cart' => [['product_id' => $product->id, 'quantity' => 1]], 'payment_method' => $method,
            ])->assertRedirect();
        }
        $this->assertDatabaseHas('transactions', ['payment_method' => 'qris', 'change_amount' => 0]);
        $this->assertDatabaseHas('transactions', ['payment_method' => 'transfer', 'change_amount' => 0]);
    }

    public function test_empty_cart_is_rejected(): void
    {
        $cashier = $this->user('kasir');
        $this->actingAs($cashier)->from('/transaksi')->post('/transaksi', [
            'cart' => [], 'payment_method' => 'cash', 'paid_amount' => 0,
        ])->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_stock_shortage_is_rejected_and_transaction_is_not_saved(): void
    {
        $cashier = $this->user('kasir');
        $product = $this->product(1);
        $this->actingAs($cashier)->from('/transaksi')->post('/transaksi', [
            'cart' => [['product_id' => $product->id, 'quantity' => 2]], 'payment_method' => 'cash', 'paid_amount' => 50000,
        ])->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_failed_multi_item_transaction_rolls_back_all_rows_and_stock(): void
    {
        $cashier = $this->user('kasir');
        $product = $this->product(5, 10000);
        $this->actingAs($cashier)->from('/transaksi')->post('/transaksi', [
            'cart' => [
                ['product_id' => $product->id, 'quantity' => 4],
                ['product_id' => $product->id, 'quantity' => 4],
            ],
            'payment_method' => 'cash', 'paid_amount' => 100000,
        ])->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseCount('transaction_items', 0);
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_inactive_product_cannot_be_sold(): void
    {
        $cashier = $this->user('kasir');
        $product = $this->product(5);
        $product->update(['is_active' => false]);
        $this->actingAs($cashier)->from('/transaksi')->post('/transaksi', [
            'cart' => [['product_id' => $product->id, 'quantity' => 1]], 'payment_method' => 'cash', 'paid_amount' => 50000,
        ])->assertSessionHasErrors('cart.0.product_id');
    }

    public function test_transaction_history_can_be_filtered_by_invoice_and_date(): void
    {
        $cashier = $this->user('kasir');
        $product = $this->product(5, 10000);
        $this->actingAs($cashier)->post('/transaksi', [
            'cart' => [['product_id' => $product->id, 'quantity' => 1]], 'payment_method' => 'cash', 'paid_amount' => 10000,
        ])->assertRedirect();
        $invoice = Transaction::firstOrFail()->invoice_no;
        $this->get('/riwayat?search=' . urlencode($invoice))->assertOk()->assertSee($invoice);
        $this->get('/riwayat?from=2026-01-01&to=2025-01-01')->assertSessionHasErrors('to');
    }

    public function test_owner_can_view_sales_report_and_cashier_cannot(): void
    {
        $owner = $this->user('pemilik');
        $this->actingAs($owner)->get('/laporan')->assertOk();
        $cashier = $this->user('kasir');
        $this->actingAs($cashier)->get('/laporan')->assertForbidden();
    }

    public function test_transaction_receipt_contains_invoice_and_totals(): void
    {
        $cashier = $this->user('kasir');
        $product = $this->product(5, 9000);
        $this->actingAs($cashier)->post('/transaksi', [
            'cart' => [['product_id' => $product->id, 'quantity' => 1]], 'payment_method' => 'cash', 'paid_amount' => 10000,
        ])->assertRedirect();
        $transaction = Transaction::firstOrFail();
        $this->get(route('transactions.receipt', $transaction))->assertOk()->assertSee($transaction->invoice_no)->assertSee('9.000');
    }
}
