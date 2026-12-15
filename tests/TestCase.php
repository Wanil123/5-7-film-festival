<?php

namespace Tests;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    protected function utilisateur(string $roleTitle, array $attrs = []): User
    {
        $role = Role::query()->where('title', $roleTitle)->first();

        if (! $role) {
            $role = Role::factory()->create(['title' => $roleTitle]);
        }

        return User::factory()->create(array_merge([
            'role_id' => $role->id,
            'password' => 'password',
        ], $attrs));
    }
}
