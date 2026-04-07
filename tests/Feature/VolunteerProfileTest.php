<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Volunteer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolunteerProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_volunteer_can_update_profile_city()
    {
        // Create a volunteer user
        $user = User::factory()->create([
            'role' => 'volunteer',
        ]);
        
        // Ensure volunteer record exists
        $volunteer = Volunteer::create([
            'user_id' => $user->id,
            'city' => 'Old City',
        ]);

        // Login
        $this->actingAs($user);

        // Update profile
        $response = $this->post(route('volunteer.profile.update'), [
            'phone' => '1234567890',
            'city' => 'New City',
            'area_of_service' => 'Downtown',
            'available' => 'on',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        // Verify database
        $this->assertDatabaseHas('volunteers', [
            'user_id' => $user->id,
            'city' => 'New City',
        ]);
        
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'phone' => '1234567890',
        ]);
    }
}
