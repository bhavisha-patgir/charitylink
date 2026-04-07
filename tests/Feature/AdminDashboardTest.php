<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ContactMessage;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\CreditWallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        // Create an admin user for testing
        $this->admin = Admin::factory()->create();
    }

    public function test_admin_can_access_credits_module()
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.credits'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.credits.index');
    }

    public function test_admin_can_update_credits()
    {
        $user = User::factory()->create();
        $wallet = CreditWallet::create(['user_id' => $user->id, 'total_credits' => 10]);

        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.credits.update'), [
            'user_id' => $user->id,
            'action' => 'add',
            'amount' => 50,
            'reason' => 'Test Bonus',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('credit_wallets', [
            'user_id' => $user->id,
            'total_credits' => 60,
        ]);
    }

    public function test_admin_can_access_contact_messages()
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.contacts'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.contacts.index');
    }

    public function test_admin_can_toggle_message_status()
    {
        $message = ContactMessage::factory()->create(['status' => 'pending']);

        $response = $this->actingAs($this->admin, 'admin')->patch(route('admin.contacts.toggle', $message));

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'status' => 'replied',
        ]);
    }

    public function test_admin_can_access_settings()
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.settings'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.settings.index');
    }

    public function test_admin_can_update_profile()
    {
        $response = $this->actingAs($this->admin, 'admin')->put(route('admin.settings.update'), [
            'name' => 'Updated Admin Name',
            'email' => 'updated@admin.com',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('admins', [
            'id' => $this->admin->id,
            'name' => 'Updated Admin Name',
            'email' => 'updated@admin.com',
        ]);
    }

    public function test_admin_can_access_reports()
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.reports'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.index');
    }
}
