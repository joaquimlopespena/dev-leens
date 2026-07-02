<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Livewire\Volt\Volt;

test('registration screen can be rendered before the first cto account exists', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSeeVolt('pages.auth.register')
        ->assertSee('Criar primeiro acesso');
});

test('first registration creates an authorized cto account', function () {
    $component = Volt::test('pages.auth.register')
        ->set('name', 'Carla Souza')
        ->set('email', 'cto@devleens.com')
        ->set('password', 'password')
        ->set('password_confirmation', 'password');

    $component->call('register');

    $component->assertRedirect(route('dashboard', absolute: false));

    $createdUser = User::where('email', 'cto@devleens.com')->first();

    expect($createdUser)->not->toBeNull();
    expect($createdUser->role)->toBe(UserRole::Cto);
    expect($createdUser->is_authorized)->toBeTrue();
    $this->assertAuthenticatedAs($createdUser);
});

test('registration remains available after the first account is created', function () {
    User::factory()->cto()->create();

    $this->get('/register')
        ->assertOk()
        ->assertSee('Novo cadastro');
});

test('registration after the first account creates an authorized recruiter account', function () {
    User::factory()->cto()->create();

    $component = Volt::test('pages.auth.register')
        ->set('name', 'Marina Costa')
        ->set('email', 'marina@devleens.com')
        ->set('password', 'password')
        ->set('password_confirmation', 'password');

    $component->call('register');

    $component->assertRedirect(route('dashboard', absolute: false));

    $createdUser = User::where('email', 'marina@devleens.com')->first();

    expect($createdUser)->not->toBeNull();
    expect($createdUser->role)->toBe(UserRole::Recruiter);
    expect($createdUser->is_authorized)->toBeFalse();
    $this->assertAuthenticatedAs($createdUser);
});
