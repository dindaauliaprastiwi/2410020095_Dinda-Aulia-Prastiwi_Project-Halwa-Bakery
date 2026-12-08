<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
class BasicAccessTest extends TestCase {
 use RefreshDatabase;
 public function test_login_page_is_available():void { $this->get('/login')->assertOk(); }
 public function test_seeded_cashier_can_login():void { $this->seed(DatabaseSeeder::class); $this->post('/login',['username'=>'kasir','password'=>'Halwa12345'])->assertRedirect(route('transactions.create')); }
}
