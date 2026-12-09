<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesMartFixtures;
use Tests\TestCase;

class MartAuthenticationTest extends TestCase
{
    use RefreshDatabase, CreatesMartFixtures;

    public function test_customer_can_login_using_email(): void
    {
        $user = $this->customer();
        $this->post(route('login.submit'), [
            'login' => $user->email,
            'password' => 'PasswordUji123!',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_customer_can_login_using_nim(): void
    {
        $user = $this->customer();
        $user->update(['nim' => '1234567890']);
        $this->post(route('login.submit'), [
            'login' => $user->nim,
            'password' => 'PasswordUji123!',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = $this->customer();
        $this->postJson(route('login.submit'), [
            'login' => $user->email,
            'password' => 'incorrect',
        ])->assertUnprocessable()->assertJsonValidationErrors('login');
        $this->assertGuest();
    }

    public function test_empty_login_is_rejected(): void
    {
        $this->postJson(route('login.submit'), [])
            ->assertUnprocessable()->assertJsonValidationErrors(['login', 'password']);
    }

    public function test_registration_creates_customer(): void
    {
        $this->post(route('register.submit'), [
            'username' => 'mahasiswa_uji',
            'nim' => '1234567890',
            'email' => 'mahasiswa@example.test',
            'password' => 'PasswordUji123!',
            'password_confirmation' => 'PasswordUji123!',
        ])->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', [
            'email' => 'mahasiswa@example.test',
            'role' => 'customer',
        ]);
        $this->assertAuthenticated();
    }

    public function test_registration_rejects_invalid_nim(): void
    {
        $this->postJson(route('register.submit'), [
            'username' => 'mahasiswa_uji',
            'nim' => 'abc',
            'email' => 'mahasiswa@example.test',
            'password' => 'PasswordUji123!',
            'password_confirmation' => 'PasswordUji123!',
        ])->assertUnprocessable()->assertJsonValidationErrors('nim');
        $this->assertGuest();
    }

    public function test_customer_cannot_access_admin(): void
    {
        $this->actingAs($this->customer())->get(route('admin.index'))->assertForbidden();
    }

    public function test_admin_is_redirected_to_admin_dashboard(): void
    {
        $admin = $this->customer('admin');
        $this->post(route('login.submit'), [
            'login' => $admin->email,
            'password' => 'PasswordUji123!',
        ])->assertRedirect(route('admin.index'));
        $this->get(route('home'))->assertRedirect(route('admin.index'));
    }

    public function test_logout_ends_session(): void
    {
        $this->actingAs($this->customer())->post(route('logout'))
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
