<?php

namespace Tests\Feature;

use App\Models\Roster;
use App\Models\User;
use App\Services\PushNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRosterPublishTest extends TestCase
{
    use RefreshDatabase;

    public function test_publicar_rol_avisa_una_sola_vez(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $roster = Roster::create(['month' => '2027-02-01', 'source_path' => 'rosters/feb.pdf', 'status' => 'draft']);

        $this->withoutDefer();
        $this->mock(PushNotifier::class)->shouldReceive('rosterPublished')->once();

        $this->actingAs($admin)->post(route('admin.rosters.publish', $roster))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.rosters.publish', $roster)); // doble clic
    }
}
