<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketReportAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_view_their_organizations_ticket_report(): void
    {
        $organization = Organization::factory()->create();
        $otherOrganization = Organization::factory()->create();
        $manager = User::factory()->manager()->for($organization)->create();
        $otherUser = User::factory()->for($otherOrganization)->create();

        $ownTicket = Ticket::factory()
            ->for($organization)
            ->for($manager, 'creator')
            ->create(['title' => 'Visible report ticket']);
        $otherTicket = Ticket::factory()
            ->for($otherOrganization)
            ->for($otherUser, 'creator')
            ->create(['title' => 'Private report ticket']);

        $this->actingAs($manager)
            ->get(route('reports.tickets.index'))
            ->assertOk()
            ->assertSee('Ticket report')
            ->assertSee(route('reports.tickets.index'), false)
            ->assertSee($ownTicket->title)
            ->assertDontSee($otherTicket->title);
    }

    public function test_member_cannot_access_ticket_reports(): void
    {
        $organization = Organization::factory()->create();
        $member = User::factory()->for($organization)->create();

        $this->actingAs($member)
            ->get(route('reports.tickets.index'))
            ->assertForbidden();

        $this->actingAs($member)
            ->getJson(route('reports.tickets.summary'))
            ->assertForbidden();

        $this->actingAs($member)
            ->get(route('tickets.index'))
            ->assertOk()
            ->assertDontSee(route('reports.tickets.index'), false);
    }
}
