<?php

declare(strict_types=1);

use App\Enums\Division;
use App\Enums\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;

it('seeds exactly 8 accounts with expected roles and divisions', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::query()->count())->toBe(8);

    $expected = [
        'proponent@example.test' => ['Pia Proponent', 'proponent', 'RICUD'],
        'chief@example.test' => ['Carlo Chief', 'division_chief', 'RICUD'],
        'senior@example.test' => ['Sofia Senior', 'senior_officer', 'RICUD'],
        'pm@example.test' => ['Marco Manager', 'project_manager', 'RICUD'],
        'proponent2@example.test' => ['Rita Proponent', 'proponent', 'RDMD'],
        'chief2@example.test' => ['Dina Chief', 'division_chief', 'RDMD'],
        'senior2@example.test' => ['Samuel Senior', 'senior_officer', 'RDMD'],
        'pm2@example.test' => ['Mila Manager', 'project_manager', 'RDMD'],
    ];

    foreach ($expected as $email => [$name, $role, $division]) {
        $user = User::query()->where('email', $email)->first();

        expect($user)
            ->not->toBeNull()
            ->and($user->name)->toBe($name)
            ->and($user->role)->toBe(Role::from($role))
            ->and($user->division)->toBe(Division::from($division))
            ->and($user->division)->toBeInstanceOf(Division::class)
            ->and(Hash::check('password', $user->password))->toBeTrue();
    }
});

it('logs in successfully and returns the token shape', function () {
    $user = User::factory()->create([
        'name' => 'Pia Proponent',
        'email' => 'proponent@example.test',
        'password' => Hash::make('password'),
        'role' => Role::Proponent,
        'division' => Division::RICUD,
    ]);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'proponent@example.test',
        'password' => 'password',
    ])
        ->assertOk()
        ->assertJsonStructure([
            'token',
            'token_type',
            'user' => ['id', 'name', 'email', 'role', 'division'],
        ])
        ->assertJson([
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => 'Pia Proponent',
                'email' => 'proponent@example.test',
                'role' => 'proponent',
                'division' => 'RICUD',
            ],
        ]);
});

it('rejects invalid credentials with 401', function () {
    User::factory()->create([
        'email' => 'proponent@example.test',
        'password' => Hash::make('password'),
    ]);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'proponent@example.test',
        'password' => 'wrong-password',
    ])
        ->assertUnauthorized()
        ->assertJson(['message' => 'Invalid credentials.']);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'missing@example.test',
        'password' => 'password',
    ])
        ->assertUnauthorized()
        ->assertJson(['message' => 'Invalid credentials.']);
});

it('validates missing login fields with 422', function () {
    $this->postJson('/api/v1/auth/login', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'password']);
});

it('requires authentication for me and returns the user payload', function () {
    $this->getJson('/api/v1/auth/me')->assertUnauthorized();

    $user = User::factory()->create([
        'name' => 'Marco Manager',
        'email' => 'pm@example.test',
        'role' => Role::ProjectManager,
        'division' => Division::RICUD,
    ]);
    $token = $user->createToken('api')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/v1/auth/me')
        ->assertOk()
        ->assertJson([
            'id' => $user->id,
            'name' => 'Marco Manager',
            'email' => 'pm@example.test',
            'role' => 'project_manager',
            'division' => 'RICUD',
        ]);
});

it('logs out with 204 and the token no longer authenticates', function () {
    $user = User::factory()->create();
    $token = $user->createToken('api')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/v1/auth/logout')
        ->assertNoContent();

    app('auth')->forgetGuards();

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/v1/auth/me')
        ->assertUnauthorized();
});
