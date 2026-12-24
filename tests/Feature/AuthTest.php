<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_register_with_a_patient_profile(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Siti Aminah',
            'nik' => '3273010101990001',
            'dob' => '1999-01-01',
            'phone' => '081234567890',
            'email' => 'siti@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('pasien.dashboard'));
        $this->assertAuthenticatedAs(User::where('email', 'siti@example.test')->first());
        $this->assertDatabaseHas('users', [
            'email' => 'siti@example.test',
            'role' => 'pasien',
            'is_active' => 1,
        ]);
        $this->assertDatabaseHas('patients', [
            'nik' => '3273010101990001',
            'phone' => '081234567890',
        ]);
    }

    public function test_user_can_login_with_email_and_is_redirected_by_role(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('password123'),
        ]);
        $user->forceFill([
            'role' => 'admin',
            'is_active' => true,
        ])->save();

        $response = $this->post(route('login.store'), [
            'identity' => 'admin@example.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user->fresh());
    }

    public function test_patient_can_login_with_phone_number(): void
    {
        $user = User::factory()->create([
            'email' => 'patient@example.test',
            'password' => Hash::make('password123'),
        ]);

        Patient::create([
            'user_id' => $user->id,
            'nik' => '3273010101990002',
            'name' => 'Budi Santoso',
            'birth_date' => '1999-01-01',
            'phone' => '081234567891',
        ]);

        $response = $this->post(route('login.store'), [
            'identity' => '081234567891',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('pasien.dashboard'));
        $this->assertAuthenticatedAs($user->fresh());
    }

    public function test_inactive_account_cannot_login(): void
    {
        $user = User::factory()->create([
            'email' => 'inactive@example.test',
            'password' => Hash::make('password123'),
        ]);
        $user->forceFill(['is_active' => false])->save();

        $response = $this->from(route('login'))
            ->post(route('login.store'), [
                'identity' => 'inactive@example.test',
                'password' => 'password123',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('identity');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
