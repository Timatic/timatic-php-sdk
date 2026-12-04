<?php

namespace Timatic\Factories;

use Timatic\DataTransferObjects\Ticket;
use Timatic\Foundation\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    protected function definition(): array
    {
        return [
            'number' => $this->faker->word(),
            'title' => $this->faker->sentence(),
            'createdAt' => null,
            'closedAt' => null,
            'url' => $this->faker->word(),
            'customerId' => $this->faker->uuid(),
            'budgetId' => null,
        ];
    }

    protected function modelClass(): string
    {
        return Ticket::class;
    }
}
