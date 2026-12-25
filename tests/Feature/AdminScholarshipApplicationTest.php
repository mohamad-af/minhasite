<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminScholarshipApplicationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_from_applications_index(): void
    {
        $this->get(route('admin.applications.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_view_applications(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.applications.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_and_update_application_status(): void
    {
        $admin = User::factory()->admin()->create();
        $application = ScholarshipApplication::factory()->create([
            'name' => 'محمود علي',
            'status' => ApplicationStatus::New,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.applications.index'))
            ->assertOk()
            ->assertSee('محمود علي', false);

        $response = $this->actingAs($admin)->put(route('admin.applications.update', $application), [
            'status' => ApplicationStatus::Contacted->value,
            'admin_notes' => 'تم التواصل عبر الهاتف',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('scholarship_applications', [
            'id' => $application->id,
            'status' => ApplicationStatus::Contacted->value,
            'admin_notes' => 'تم التواصل عبر الهاتف',
        ]);
    }
}
