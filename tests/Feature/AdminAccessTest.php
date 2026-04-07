<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Admin;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that admins can access dashboard.
     */
    public function test_admin_can_access_dashboard(): void
    {
        /** @var \Illuminate\Contracts\Auth\Authenticatable $admin */
        $admin = Admin::factory()->create(['status' => 'active']);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.dashboard'));

        $response->assertStatus(200);
    }
    
    /**
     * Test that regular users cannot access admin dashboard.
     */
    public function test_user_cannot_access_admin_dashboard(): void
    {
        /** @var \Illuminate\Contracts\Auth\Authenticatable $user */
        $user = User::factory()->create(['role' => 'donor']);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        // Should receive 302 redirect to login or 403
        // Since our middleware redirects auth failures, likely 302 to admin/login
        $response->assertRedirect(route('admin.login')); 
    }
    
    /**
     * Test admin report access
     */
     public function test_admin_can_view_reports(): void
     {
         /** @var \Illuminate\Contracts\Auth\Authenticatable $admin */
         $admin = Admin::factory()->create(['status' => 'active']);
         
         $response = $this->actingAs($admin, 'admin')->get(route('admin.reports'));
         
         $response->assertStatus(200);
         $response->assertSee('Intelligence Hub');
     }
}
