<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'amount' => fake()->randomFloat(2, 5, 1000),
            'status' => PaymentStatus::Succeeded,
            'provider' => fake()->randomElement(['stripe', 'paypal']),
            'provider_reference' => 'pay_'.fake()->unique()->regexify('[a-z0-9]{16}'),
            'paid_at' => now(),
        ];
    }
}
