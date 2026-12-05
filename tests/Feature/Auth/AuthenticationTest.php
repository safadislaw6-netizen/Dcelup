<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('customer users can authenticate and are redirected to products page', function () {
    $user = User::factory()->create([
        'role' => 'customer',
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('products.index', absolute: false));
});

test('admin users can authenticate and are redirected to dashboard', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout and land on portal page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');

    $portalResponse = $this->get('/');
    $portalResponse->assertStatus(200);
    $portalResponse->assertSee("D'CELUP CHICKEN CRISPY", false);
    $portalResponse->assertSee("Portal Resmi Layanan & Pemesanan", false);
});
