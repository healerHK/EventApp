<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_new_users_can_register()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'testuser@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'agree_policy' => 'on'
        ]);

        $response->assertRedirect('/'); 
        $this->assertDatabaseHas('users', ['email' => 'testuser@example.test']);
    }

    public function test_user_cannot_register_without_agreeing_to_privacy_policy()
    {
        $response = $this->post('/register', [
            'name' => 'No Agree',
            'username' => 'noagree',
            'email' => 'noagree@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',

        ]);

        $response->assertSessionHasErrors();
        $this->assertDatabaseMissing('users', ['email' => 'noagree@example.test']);
    }
}
