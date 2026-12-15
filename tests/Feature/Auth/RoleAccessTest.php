<?php

namespace Tests\Feature\Auth;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_access_staff_routes_but_not_admin_routes(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->get(route('dashboard'))->assertOk();
        $this->actingAs($staff)->get(route('staff.tickets.index'))->assertOk();
        $this->actingAs($staff)->get(route('admin.tickets.index'))->assertForbidden();
    }

    public function test_admin_can_access_admin_routes_but_not_staff_routes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.tickets.index'))->assertOk();
        $this->actingAs($admin)->get(route('staff.tickets.index'))->assertForbidden();
    }

    public function test_ticket_policy_enforces_rbac_rules(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->staff()->create();
        $otherStaff = User::factory()->staff()->create();

        $openTicket = Ticket::factory()->open()->for($owner)->create();
        $inProgressTicket = Ticket::factory()->inProgress()->for($owner)->create();

        // Owner staff: can view all own tickets, edit/delete ONLY when Open
        $this->assertTrue($owner->can('view', $openTicket));
        $this->assertTrue($owner->can('update', $openTicket));
        $this->assertTrue($owner->can('delete', $openTicket));
        $this->assertTrue($owner->can('view', $inProgressTicket));
        $this->assertFalse($owner->can('update', $inProgressTicket));
        $this->assertFalse($owner->can('delete', $inProgressTicket));
        $this->assertFalse($owner->can('updateStatus', $openTicket));

        // Other staff: cannot view, edit, or delete someone else's ticket
        $this->assertFalse($otherStaff->can('view', $openTicket));
        $this->assertFalse($otherStaff->can('update', $openTicket));
        $this->assertFalse($otherStaff->can('delete', $openTicket));

        // Admin: can view all, update status, and delete any ticket, cannot create staff tickets
        $this->assertTrue($admin->can('view', $openTicket));
        $this->assertTrue($admin->can('updateStatus', $openTicket));
        $this->assertTrue($admin->can('delete', $inProgressTicket));
        $this->assertFalse($admin->can('create', Ticket::class));
    }
}
