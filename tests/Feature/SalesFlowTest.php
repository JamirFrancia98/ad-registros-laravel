<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\ColorsSeeder;
use Database\Seeders\DemoHistorySeeder;
use Database\Seeders\DemoSalesSeeder;
use Database\Seeders\IphoneModelsSeeder;
use Database\Seeders\StorageOptionsSeeder;
use Database\Seeders\SuppliersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            StorageOptionsSeeder::class,
            IphoneModelsSeeder::class,
            ColorsSeeder::class,
            SuppliersSeeder::class,
        ]);
    }

    public function test_guests_are_sent_to_the_admin_login(): void
    {
        foreach (['/compras', '/registro-producto', '/ventas', '/ventas/crear', '/analisis', '/api/analisis/summary', '/proveedores'] as $url) {
            $this->get($url)->assertRedirect(route('filament.admin.auth.login'));
        }
    }

    public function test_the_home_page_stays_public(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_a_sale_stores_the_customer_dni_and_the_accessories(): void
    {
        $purchase = Purchase::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post('/ventas', $this->saleForm($purchase, '71234567', [
                ['name' => 'Case', 'qty' => 2, 'price' => 25],
            ]))
            ->assertRedirect(route('sales.index'));

        $customer = Customer::sole();
        $this->assertSame('71234567', $customer->document_number);
        $this->assertSame('DNI', $customer->document_type);

        $sale = Sale::sole();
        $this->assertEquals(50, $sale->total_items);
        $this->assertEquals(1500 + 50, $sale->grand_total);
    }

    public function test_a_returning_customer_is_reused_by_dni(): void
    {
        [$first, $second] = Purchase::factory()->count(2)->create();
        $user = User::factory()->create();

        $this->actingAs($user)->post('/ventas', $this->saleForm($first, '71234567'));
        $this->actingAs($user)->post('/ventas', $this->saleForm($second, '71234567'));

        $this->assertSame(1, Customer::count());
        $this->assertSame(2, Customer::sole()->sales()->count());
    }

    public function test_the_sales_list_can_be_searched_by_dni(): void
    {
        $purchase = Purchase::factory()->create();
        $user = User::factory()->create();
        $this->actingAs($user)->post('/ventas', $this->saleForm($purchase, '71234567'));

        $this->actingAs($user)->get('/ventas?q=7123')->assertOk()->assertSee('71234567');
    }

    public function test_the_demo_seeders_run(): void
    {
        $this->seed([DemoSalesSeeder::class, DemoHistorySeeder::class]);

        $this->assertGreaterThan(0, Sale::count());
        $this->assertSame(0, Customer::whereNull('document_number')->count());
    }

    private function saleForm(Purchase $purchase, string $dni, array $items = []): array
    {
        return [
            'first_name' => 'Ana',
            'last_name' => 'Quispe',
            'dni' => $dni,
            'phone' => '987654321',
            'purchase_id' => $purchase->id,
            'sold_at' => now()->toDateString(),
            'sold_price' => 1500,
            'items' => $items,
        ];
    }
}
