<?php

namespace Database\Factories;

use App\Domain\IdentityAndAccess\Enums\UserRole;
use App\Domain\IdentityAndAccess\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => UserRole::Buyer->value,
            'remember_token' => Str::random(10),
        ];
    }

    public function vendor(): static
    {
        return $this->state(fn() => ['role' => UserRole::Vendor->value]);
    }

    public function buyer(): static
    {
        return $this->state(fn() => ['role' => UserRole::Buyer->value]);
    }
}
