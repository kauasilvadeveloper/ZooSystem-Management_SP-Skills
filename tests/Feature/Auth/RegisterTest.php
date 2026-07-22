<?php

use App\Models\User;

// --- SHOW REGISTER FORM ---

test('renders the registration view for unauthenticated users', function () {
    $this->get(route('register'))
        ->assertOk()
        ->assertViewIs('register');
});

// --- USER REGISTRATION PROCESS ---

test('creates a new user and redirects to login with success message', function () {
    $password = "testPassword";

    $payload = [
        'name'                  => fake()->name(),
        'email'                 => fake()->unique()->safeEmail(),
        'password'              => $password,
        'password_confirmation' => $password,
    ];

    $response = $this->post(route('register'), $payload);

    $response->assertRedirect(route('login'))
        ->assertSessionHas('success', 'Usuário criado com sucesso!');

    $this->assertDatabaseHas('users', [
        'email' => $payload['email'],
    ]);
});

