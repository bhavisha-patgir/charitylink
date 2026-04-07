<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class RegistrationTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    /**
     * Test successful registration.
     */
    public function test_new_users_can_register()
    {
        $response = $this->post('/register', [
            'name' => 'Test Register User',
            'email' => 'testregister@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'donor',
            'phone' => '1234567890',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'testregister@example.com',
            'name' => 'Test Register User',
            'role' => 'donor',
            'status' => 'active',
        ]);
    }

    /**
     * Test validation.
     */
    public function test_registration_requires_fields()
    {
        $response = $this->post('/register', []);
        $response->assertSessionHasErrors(['name', 'email', 'password', 'role']);
    }
}
