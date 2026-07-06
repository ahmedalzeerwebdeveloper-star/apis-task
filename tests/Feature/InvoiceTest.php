<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_invoice(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $customer = Customer::factory()->create();

        $response = $this->postJson('/api/invoices', [
            'customer_id' => $customer->id,
            'invoice_number' => 'INV-2026-001',
            'invoice_date' => '2026-07-06',
            'subtotal' => 1000.00,
            'tax' => 140.00,
            'discount' => 50.00,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'status' => true,
                'message' => 'Invoice created successfully',
                'data' => [
                    'invoice_number' => 'INV-2026-001',
                    'total' => 1090.00,
                ],
            ]);

        $this->assertDatabaseHas('invoices', [
            'invoice_number' => 'INV-2026-001',
            'total' => 1090.00,
        ]);
    }

    public function test_invoice_creation_fails_for_nonexistent_customer(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/invoices', [
            'customer_id' => 9999,
            'invoice_number' => 'INV-2026-002',
            'invoice_date' => '2026-07-06',
            'subtotal' => 500.00,
            'tax' => 70.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['errors' => ['customer_id']]);
    }

    public function test_invoice_creation_fails_with_negative_amounts(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $customer = Customer::factory()->create();

        $response = $this->postJson('/api/invoices', [
            'customer_id' => $customer->id,
            'invoice_number' => 'INV-2026-003',
            'invoice_date' => '2026-07-06',
            'subtotal' => -100.00,
            'tax' => 14.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['errors' => ['subtotal']]);
    }

    public function test_unauthenticated_user_cannot_create_invoice(): void
    {
        $response = $this->postJson('/api/invoices', [
            'customer_id' => 1,
            'invoice_number' => 'INV-2026-004',
            'invoice_date' => '2026-07-06',
            'subtotal' => 100.00,
            'tax' => 14.00,
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'status' => false,
                'message' => 'Unauthenticated.',
            ]);
    }
}
