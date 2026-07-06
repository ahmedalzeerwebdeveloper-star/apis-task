<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 100, 10000);
        $tax = round($subtotal * 0.14, 2);
        $discount = fake()->optional(0.3)->randomFloat(2, 0, 200) ?? 0;

        return [
            'customer_id' => Customer::factory(),
            'invoice_number' => 'INV-'.fake()->unique()->numerify('####'),
            'invoice_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => round($subtotal + $tax - $discount, 2),
        ];
    }
}
