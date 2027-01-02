<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMemberTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_no_admin_no_entra_a_miembros(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.members.index'))
            ->assertForbidden();
    }

    public function test_admin_agrega_miembro_con_email_normalizado(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.members.store'), ['name' => 'Ana', 'email' => '  Ana@Coro.com '])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('members', ['email' => 'ana@coro.com']);
    }

    public function test_no_permite_email_duplicado_aunque_cambien_mayusculas(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Member::create(['name' => 'Ana', 'email' => 'ana@coro.com']);

        $this->actingAs($admin)
            ->post(route('admin.members.store'), ['name' => 'Ana 2', 'email' => 'ANA@coro.com'])
            ->assertSessionHasErrors('email');

        $this->assertSame(1, Member::count());
    }
}
