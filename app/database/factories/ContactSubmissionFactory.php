<?php

namespace Database\Factories;

use App\Enums\LeadStatus;
use App\Models\ContactSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactSubmission>
 */
class ContactSubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => null,
            'company' => null,
            'service_interest' => null,
            'message' => fake()->paragraph(),
            'source_page' => null,
            'status' => LeadStatus::NEW->value,
            'notes' => null,
            'assigned_to' => null,
            'responded_at' => null,
        ];
    }
}
