<?php

namespace Tests\Feature\Staff;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffTicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_sees_only_own_tickets_and_empty_state_when_none_exist(): void
    {
        $staff = User::factory()->staff()->create();
        $otherStaff = User::factory()->staff()->create();

        $this->actingAs($staff)
            ->get(route('staff.tickets.index'))
            ->assertOk()
            ->assertSee('Belum ada tiket yang dikirim');

        $ownTicket = Ticket::factory()->open()->for($staff)->create([
            'title' => 'WiFi ruang keuangan terputus',
        ]);
        $otherTicket = Ticket::factory()->open()->for($otherStaff)->create([
            'title' => 'Laptop gudang tidak menyala',
        ]);

        $this->actingAs($staff)
            ->get(route('staff.tickets.index'))
            ->assertOk()
            ->assertSee($ownTicket->title)
            ->assertDontSee($otherTicket->title);
    }

    public function test_staff_can_create_ticket_with_forced_open_status_and_validation(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)
            ->get(route('staff.tickets.create'))
            ->assertOk()
            ->assertSee('Buat Tiket Baru');

        $this->actingAs($staff)
            ->post(route('staff.tickets.store'), [
                'title' => '',
                'description' => '',
                'priority' => 'urgent',
            ])
            ->assertSessionHasErrors(['title', 'description', 'priority']);

        $response = $this->actingAs($staff)->post(route('staff.tickets.store'), [
            'title' => 'Email kantor tidak bisa login',
            'description' => 'Muncul pesan kata sandi salah sejak pagi.',
            'priority' => TicketPriority::High->value,
            'status' => TicketStatus::Closed->value,
        ]);

        $ticket = Ticket::query()->where('title', 'Email kantor tidak bisa login')->firstOrFail();

        $response->assertRedirect(route('staff.tickets.show', $ticket));

        $this->assertSame($staff->id, $ticket->user_id);
        $this->assertSame(TicketPriority::High, $ticket->priority);
        $this->assertSame(TicketStatus::Open, $ticket->status);
    }

    public function test_staff_can_view_own_ticket_and_action_buttons_reflect_status(): void
    {
        $staff = User::factory()->staff()->create();
        $openTicket = Ticket::factory()->open()->for($staff)->create();
        $inProgressTicket = Ticket::factory()->inProgress()->for($staff)->create();
        $closedTicket = Ticket::factory()->closed()->for($staff)->create();

        $this->actingAs($staff)
            ->get(route('staff.tickets.show', $openTicket))
            ->assertOk()
            ->assertSee($openTicket->title)
            ->assertSee('Edit Tiket')
            ->assertSee('Hapus Tiket');

        $this->actingAs($staff)
            ->get(route('staff.tickets.show', $inProgressTicket))
            ->assertOk()
            ->assertSee($inProgressTicket->title)
            ->assertDontSee('Edit Tiket')
            ->assertDontSee('Hapus Tiket');

        $this->actingAs($staff)
            ->get(route('staff.tickets.show', $closedTicket))
            ->assertOk()
            ->assertSee($closedTicket->title)
            ->assertDontSee('Edit Tiket')
            ->assertDontSee('Hapus Tiket');
    }

    public function test_staff_can_edit_and_update_own_open_ticket_without_changing_status(): void
    {
        $staff = User::factory()->staff()->create();
        $ticket = Ticket::factory()->open()->for($staff)->create([
            'title' => 'Judul lama',
            'description' => 'Deskripsi lama',
            'priority' => TicketPriority::Low,
        ]);

        $this->actingAs($staff)
            ->get(route('staff.tickets.edit', $ticket))
            ->assertOk()
            ->assertSee('Edit Tiket');

        $response = $this->actingAs($staff)->put(route('staff.tickets.update', $ticket), [
            'title' => 'Judul baru yang lebih jelas',
            'description' => 'Deskripsi baru setelah pengecekan ulang.',
            'priority' => TicketPriority::Medium->value,
            'status' => TicketStatus::Closed->value,
        ]);

        $response->assertRedirect(route('staff.tickets.show', $ticket));

        $ticket->refresh();
        $this->assertSame('Judul baru yang lebih jelas', $ticket->title);
        $this->assertSame('Deskripsi baru setelah pengecekan ulang.', $ticket->description);
        $this->assertSame(TicketPriority::Medium, $ticket->priority);
        $this->assertSame(TicketStatus::Open, $ticket->status);
    }

    public function test_staff_can_delete_own_open_ticket(): void
    {
        $staff = User::factory()->staff()->create();
        $ticket = Ticket::factory()->open()->for($staff)->create();

        $this->actingAs($staff)
            ->delete(route('staff.tickets.destroy', $ticket))
            ->assertRedirect(route('staff.tickets.index'));

        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_staff_receives_403_for_another_staff_ticket(): void
    {
        $staff = User::factory()->staff()->create();
        $otherStaff = User::factory()->staff()->create();
        $otherTicket = Ticket::factory()->open()->for($otherStaff)->create();

        $this->actingAs($staff)->get(route('staff.tickets.show', $otherTicket))->assertForbidden();
        $this->actingAs($staff)->get(route('staff.tickets.edit', $otherTicket))->assertForbidden();
        $this->actingAs($staff)->put(route('staff.tickets.update', $otherTicket), [
            'title' => 'Ubah paksa',
            'description' => 'Tidak diizinkan',
            'priority' => TicketPriority::High->value,
        ])->assertForbidden();
        $this->actingAs($staff)->delete(route('staff.tickets.destroy', $otherTicket))->assertForbidden();

        $this->assertDatabaseHas('tickets', ['id' => $otherTicket->id]);
    }

    public function test_staff_receives_403_when_editing_or_deleting_non_open_ticket(): void
    {
        $staff = User::factory()->staff()->create();
        $inProgressTicket = Ticket::factory()->inProgress()->for($staff)->create();
        $closedTicket = Ticket::factory()->closed()->for($staff)->create();

        foreach ([$inProgressTicket, $closedTicket] as $ticket) {
            $this->actingAs($staff)->get(route('staff.tickets.edit', $ticket))->assertForbidden();
            $this->actingAs($staff)->put(route('staff.tickets.update', $ticket), [
                'title' => 'Ubah setelah diproses',
                'description' => 'Seharusnya ditolak',
                'priority' => TicketPriority::Low->value,
            ])->assertForbidden();
            $this->actingAs($staff)->delete(route('staff.tickets.destroy', $ticket))->assertForbidden();

            $this->assertDatabaseHas('tickets', ['id' => $ticket->id]);
        }
    }

    public function test_admin_receives_403_when_accessing_staff_ticket_routes(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $ticket = Ticket::factory()->open()->for($staff)->create();

        $this->actingAs($admin)->get(route('staff.tickets.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('staff.tickets.create'))->assertForbidden();
        $this->actingAs($admin)->post(route('staff.tickets.store'), [
            'title' => 'Tes admin',
            'description' => 'Admin tidak boleh lewat route staff',
            'priority' => TicketPriority::Low->value,
        ])->assertForbidden();
        $this->actingAs($admin)->get(route('staff.tickets.show', $ticket))->assertForbidden();
        $this->actingAs($admin)->get(route('staff.tickets.edit', $ticket))->assertForbidden();
        $this->actingAs($admin)->put(route('staff.tickets.update', $ticket), [
            'title' => 'Tes admin',
            'description' => 'Admin tidak boleh lewat route staff',
            'priority' => TicketPriority::Low->value,
        ])->assertForbidden();
        $this->actingAs($admin)->delete(route('staff.tickets.destroy', $ticket))->assertForbidden();
    }
}
