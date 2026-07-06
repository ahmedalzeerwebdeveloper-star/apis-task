<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_customer(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/customers', [
            'name' => 'Ahmed Ali',
            'phone' => '01012345678',
            'email' => 'ahmed@example.com',
            'address' => 'Cairo, Egypt',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'status' => true,
                'message' => 'Customer created successfully',
                'data' => [
                    'name' => 'Ahmed Ali',
                    'phone' => '01012345678',
                    'email' => 'ahmed@example.com',
                ],
            ]);

        $this->assertDatabaseHas('customers', [
            'phone' => '01012345678',
        ]);
    }

    public function test_customer_creation_fails_with_validation_errors(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/customers', [
            'name' => '',
            'phone' => '',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'status' => false,
                'message' => 'Validation failed.',
            ])
            ->assertJsonStructure(['errors' => ['name', 'phone']]);
    }

    public function test_unauthenticated_user_cannot_access_customers(): void
    {
        $response = $this->getJson('/api/customers');

        $response->assertStatus(401)
            ->assertJson([
                'status' => false,
                'message' => 'Unauthenticated.',
            ]);
    }

    public function test_customer_list_supports_search(): void
    {
        Sanctum::actingAs(User::factory()->create());

        Customer::factory()->create(['name' => 'Unique Name XYZ', 'phone' => '01111111111']);
        Customer::factory()->create(['name' => 'Other Person', 'phone' => '01222222222']);

        $response = $this->getJson('/api/customers?search=Unique');

        $response->assertStatus(200)
            ->assertJsonPath('data.items.0.name', 'Unique Name XYZ');
    }
}
