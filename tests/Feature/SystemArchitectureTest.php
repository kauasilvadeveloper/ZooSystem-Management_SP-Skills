<?php

test('ensures that environment variables and database connections are isolated', function () {
    expect(config('app.env'))->toBe('testing')
        ->and(config('database.default'))->toBeIn(['mysql', 'pgsql'])
        ->and(DB::connection()->getDatabaseName())->toBe(env('DB_DATABASE'));
});

test('renders the landing page with the fundamental navigation elements', function () {
    $this->get(route("home"))
        ->assertOk()
        ->assertSeeInOrder([
            'Bem vindo(a) ao ZooSystem Management',
            'Acessar',
            'Cadastrar',
        ]);
});


