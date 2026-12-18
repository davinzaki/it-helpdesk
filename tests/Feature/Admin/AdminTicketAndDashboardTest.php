<?php

namespace Tests\Feature\Admin;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTicketAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_accurate_summary_and_five_recent_tickets_for_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $staffOne = User::factory()->staff()->create(['name' => 'Rina Kusuma']);
        $staffTwo = User::factory()->staff()->create(['name' => 'Budi Santoso']);

        Ticket::factory()->open()->for($staffOne)->create([
            'title' => 'Tiket Lama Pertama',
            'created_at' => now()->subDays(6),
        ]);
        Ticket::factory()->open()->for($staffOne)->create([
            'title' => 'Tiket Terbaru 1',
            'created_at' => now()->subDays(5),
        ]);
        Ticket::factory()->inProgress()->for($staffOne)->create([
            'title' => 'Tiket Terbaru 2',
            'created_at' => now()->subDays(4),
        ]);
        Ticket::factory()->inProgress()->for($staffTwo)->create([
            'title' => 'Tiket Terbaru 3',
            'created_at' => now()->subDays(3),
        ]);
        Ticket::factory()->closed()->for($staffTwo)->create([
            'title' => 'Tiket Terbaru 4',
            'created_at' => now()->subDays(2),
        ]);
        Ticket::factory()->open()->for($staffTwo)->create([
            'title' => 'Tiket Terbaru 5',
            'created_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewHas('summary', [
                'total' => 6,
                'open' => 3,
                'in_progress' => 2,
                'closed' => 1,
            ])
            ->assertSee('Tiket Terbaru 5')
            ->assertSee('Tiket Terbaru 1')
            ->assertDontSee('Tiket Lama Pertama');
    }

    public function test_dashboard_displays_accurate_summary_only_for_logged_in_staff(): void
    {
        $staffOne = User::factory()->staff()->create();
        $staffTwo = User::factory()->staff()->create();

        Ticket::factory()->open()->for($staffOne)->create(['title' => 'Kendala VPN Staff Satu']);
        Ticket::factory()->inProgress()->for($staffOne)->create(['title' => 'Kendala Printer Staff Satu']);

        Ticket::factory()->open()->for($staffTwo)->create(['title' => 'Kendala Email Staff Dua']);
        Ticket::factory()->closed()->for($staffTwo)->create(['title' => 'Kendala Laptop Staff Dua']);

        $response = $this->actingAs($staffOne)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewHas('summary', [
                'total' => 2,
                'open' => 1,
                'in_progress' => 1,
                'closed' => 0,
            ])
            ->assertSee('Kendala VPN Staff Satu')
            ->assertSee('Kendala Printer Staff Satu')
            ->assertDontSee('Kendala Email Staff Dua')
            ->assertDontSee('Kendala Laptop Staff Dua');
    }

    public function test_dashboard_shows_empty_state_when_no_tickets_exist(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('summary', [
                'total' => 0,
                'open' => 0,
                'in_progress' => 0,
                'closed' => 0,
            ])
            ->assertSee('Belum ada tiket yang tercatat.');

        $this->actingAs($staff)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('summary', [
                'total' => 0,
                'open' => 0,
                'in_progress' => 0,
                'closed' => 0,
            ])
            ->assertSee('Belum ada tiket yang tercatat.');
    }

    public function test_admin_can_view_all_tickets_and_filter_by_status_and_priority(): void
    {
        $admin = User::factory()->admin()->create();
        $staffOne = User::factory()->staff()->create(['name' => 'Rina Kusuma']);
        $staffTwo = User::factory()->staff()->create(['name' => 'Budi Santoso']);

        Ticket::factory()->for($staffOne)->create([
            'title' => 'VPN Terputus',
            'status' => TicketStatus::Open,
            'priority' => TicketPriority::High,
        ]);
        Ticket::factory()->for($staffOne)->create([
            'title' => 'Printer Macet',
            'status' => TicketStatus::InProgress,
            'priority' => TicketPriority::Medium,
        ]);
        Ticket::factory()->for($staffTwo)->create([
            'title' => 'Instalasi Git',
            'status' => TicketStatus::Closed,
            'priority' => TicketPriority::Low,
        ]);

        // Semua tiket tampil tanpa filter
        $this->actingAs($admin)
            ->get(route('admin.tickets.index'))
            ->assertOk()
            ->assertSee('VPN Terputus')
            ->assertSee('Printer Macet')
            ->assertSee('Instalasi Git')
            ->assertSee('Rina Kusuma')
            ->assertSee('Budi Santoso');

        // Filter berdasarkan status
        $this->actingAs($admin)
            ->get(route('admin.tickets.index', ['status' => TicketStatus::InProgress->value]))
            ->assertOk()
            ->assertSee('Printer Macet')
            ->assertDontSee('VPN Terputus')
            ->assertDontSee('Instalasi Git');

        // Filter berdasarkan prioritas
        $this->actingAs($admin)
            ->get(route('admin.tickets.index', ['priority' => TicketPriority::High->value]))
            ->assertOk()
            ->assertSee('VPN Terputus')
            ->assertDontSee('Printer Macet')
            ->assertDontSee('Instalasi Git');

        // Filter kombinasi status dan prioritas
        $this->actingAs($admin)
            ->get(route('admin.tickets.index', [
                'status' => TicketStatus::Closed->value,
                'priority' => TicketPriority::Low->value,
            ]))
            ->assertOk()
            ->assertSee('Instalasi Git')
            ->assertDontSee('VPN Terputus')
            ->assertDontSee('Printer Macet');
    }

    public function test_admin_can_view_ticket_detail_and_update_status_progression(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create(['name' => 'Rina Kusuma']);
        $ticket = Ticket::factory()->open()->for($staff)->create([
            'title' => 'Tidak bisa akses server staging',
            'description' => 'Muncul error 502 setiap kali membuka halaman staging.',
            'priority' => TicketPriority::High,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Tidak bisa akses server staging')
            ->assertSee('Muncul error 502 setiap kali membuka halaman staging.')
            ->assertSee('Rina Kusuma');

        // Open -> In Progress
        $this->actingAs($admin)
            ->from(route('admin.tickets.show', $ticket))
            ->patch(route('admin.tickets.update-status', $ticket), [
                'status' => TicketStatus::InProgress->value,
            ])
            ->assertRedirect(route('admin.tickets.show', $ticket))
            ->assertSessionHas('status');

        $this->assertSame(TicketStatus::InProgress, $ticket->fresh()->status);

        // In Progress -> Closed
        $this->actingAs($admin)
            ->from(route('admin.tickets.show', $ticket))
            ->patch(route('admin.tickets.update-status', $ticket), [
                'status' => TicketStatus::Closed->value,
            ])
            ->assertRedirect(route('admin.tickets.show', $ticket))
            ->assertSessionHas('status');

        $this->assertSame(TicketStatus::Closed, $ticket->fresh()->status);

        // Invalid status ditolak
        $this->actingAs($admin)
            ->from(route('admin.tickets.show', $ticket))
            ->patch(route('admin.tickets.update-status', $ticket), [
                'status' => 'invalid_status',
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_admin_can_delete_ticket_with_any_status(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();

        $openTicket = Ticket::factory()->open()->for($staff)->create();
        $inProgressTicket = Ticket::factory()->inProgress()->for($staff)->create();
        $closedTicket = Ticket::factory()->closed()->for($staff)->create();

        foreach ([$openTicket, $inProgressTicket, $closedTicket] as $ticket) {
            $this->actingAs($admin)
                ->delete(route('admin.tickets.destroy', $ticket))
                ->assertRedirect(route('admin.tickets.index'))
                ->assertSessionHas('status');

            $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
        }
    }

    public function test_staff_cannot_access_admin_ticket_routes_or_mutate_status(): void
    {
        $staff = User::factory()->staff()->create();
        $ticket = Ticket::factory()->open()->for($staff)->create();

        $this->actingAs($staff)
            ->get(route('admin.tickets.index'))
            ->assertForbidden();

        $this->actingAs($staff)
            ->get(route('admin.tickets.show', $ticket))
            ->assertForbidden();

        $this->actingAs($staff)
            ->patch(route('admin.tickets.update-status', $ticket), [
                'status' => TicketStatus::InProgress->value,
            ])
            ->assertForbidden();

        $this->actingAs($staff)
            ->delete(route('admin.tickets.destroy', $ticket))
            ->assertForbidden();

        $this->assertSame(TicketStatus::Open, $ticket->fresh()->status);
        $this->assertDatabaseHas('tickets', ['id' => $ticket->id]);
    }
}
