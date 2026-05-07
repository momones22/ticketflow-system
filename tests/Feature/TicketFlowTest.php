<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_create_and_view_their_own_ticket(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $response = $this
            ->actingAs($customer)
            ->post(route('tickets.store'), [
                'title' => 'Payment issue',
                'description' => 'I was charged twice for the same subscription renewal.',
                'priority' => 'high',
            ]);

        $ticket = Ticket::firstWhere('title', 'Payment issue');

        $response->assertRedirect(route('tickets.show', $ticket));
        $this->assertNotNull($ticket);
        $this->assertSame($customer->id, $ticket->user_id);

        $this->actingAs($customer)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Payment issue');
    }

    public function test_agent_can_view_only_assigned_tickets(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $agent = User::factory()->create();
        $agent->assignRole('agent');

        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $assignedTicket = Ticket::create([
            'title' => 'Assigned issue',
            'description' => 'This ticket belongs to the authenticated agent.',
            'status' => Ticket::STATUS_IN_PROGRESS,
            'priority' => Ticket::PRIORITY_MEDIUM,
            'user_id' => $customer->id,
            'assigned_to' => $agent->id,
        ]);

        $otherTicket = Ticket::create([
            'title' => 'Other issue',
            'description' => 'This ticket is not assigned to the authenticated agent.',
            'status' => Ticket::STATUS_OPEN,
            'priority' => Ticket::PRIORITY_LOW,
            'user_id' => $customer->id,
        ]);

        $this->actingAs($agent)
            ->get(route('tickets.show', $assignedTicket))
            ->assertOk()
            ->assertSee('Assigned issue');

        $this->actingAs($agent)
            ->get(route('tickets.show', $otherTicket))
            ->assertForbidden();
    }
}
