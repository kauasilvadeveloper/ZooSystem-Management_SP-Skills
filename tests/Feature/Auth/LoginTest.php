<?php

use App\Models\User;

// --- SHOW LOGIN FORM ---
test('renders the login view for unauthenticated users', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertViewIs('login');
});

test('redirects authenticated users to the dashboard page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('login'))
        ->assertRedirect(route('dashboard'));
});

// --- AUTHENTICATION PROCESS ---
test('authenticates user and redirects to dashboard page with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'dev@zoodata.com',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post(route('login'), [
        'email' => 'dev@zoodata.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('dashboard'))
        ->assertSessionHas('success', 'Login efetuado com sucesso!');

    $this->assertAuthenticatedAs($user);
});

test('fails authentication with invalid credentials and shows error message', function () {
    User::factory()->create(['email' => 'existente@zoodata.com']);

    $response = $this->from(route('login'))
        ->post(route('login'), [
            'email' => 'existente@zoodata.com',
            'password' => 'wrong_password',
        ]);

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors(['error' => 'Email ou Senha de acesso inválidos']);

    $this->assertGuest();
});

test('validates required fields for email and password', function (string $field, string $value, string $errorMessage) {
    $response = $this->from(route('login'))
        ->post(route('login'), [
            $field => $value,
        ]);

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors([$field => $errorMessage]);

    $this->assertGuest();
})->with([
    'missing email' => ['email', '', 'O campo email é obrigatório'],
    'missing password' => ['password', '', 'O campo senha é obrigatório'],
]);
