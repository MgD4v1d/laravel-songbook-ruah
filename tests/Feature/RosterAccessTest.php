<?php

namespace Tests\Feature;

use App\Models\DeviceToken;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Kreait\Firebase\JWT\Action\VerifyIdToken;
use Kreait\Firebase\JWT\Action\VerifyIdToken\Handler;
use Kreait\Firebase\JWT\Contract\Token;
use Kreait\Firebase\JWT\IdTokenVerifier;
use Kreait\Firebase\JWT\SecureToken;
use Tests\TestCase;

class RosterAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.api_key' => 'test-key']);

        // Verificador falso: el "token" es el propio email; "invalido" simula un token vencido o falsificado
        $this->app->instance(IdTokenVerifier::class, new IdTokenVerifier(new class implements Handler
        {
            public function handle(VerifyIdToken $action): Token
            {
                if ($action->token() === 'invalido') {
                    throw new \RuntimeException('Token inválido');
                }

                return SecureToken::withValues($action->token(), [], [
                    'email' => $action->token(),
                    'email_verified' => true,
                ]);
            }
        }));
    }

    private function getRoster(?string $token = null)
    {
        $headers = ['X-API-KEY' => 'test-key'];
        if ($token) {
            $headers['Authorization'] = "Bearer {$token}";
        }

        return $this->getJson('/api/roster', $headers);
    }

    public function test_sin_api_key_responde_401(): void
    {
        $this->getJson('/api/roster', ['Authorization' => 'Bearer ana@coro.com'])->assertUnauthorized();
    }

    public function test_sin_token_responde_401(): void
    {
        $this->getRoster()->assertUnauthorized()->assertJson(['code' => 'unauthenticated']);
    }

    public function test_token_invalido_responde_401(): void
    {
        $this->getRoster('invalido')->assertUnauthorized()->assertJson(['code' => 'invalid_token']);
    }

    public function test_quien_no_es_miembro_recibe_403(): void
    {
        $this->getRoster('extrano@gmail.com')->assertForbidden()->assertJson(['code' => 'not_member']);
    }

    public function test_miembro_inactivo_recibe_403(): void
    {
        Member::create(['name' => 'Ana', 'email' => 'ana@coro.com', 'active' => false]);

        $this->getRoster('ana@coro.com')->assertForbidden()->assertJson(['code' => 'not_member']);
    }

    public function test_miembro_activo_ve_el_rol_sin_importar_mayusculas(): void
    {
        Member::create(['name' => 'Ana', 'email' => 'ana@coro.com', 'active' => true]);

        $this->getRoster('Ana@Coro.com')->assertOk()->assertJsonStructure(['choir', 'timezone', 'entries']);
    }

    public function test_miembro_registra_su_telefono_sin_duplicar(): void
    {
        $member = Member::create(['name' => 'Ana', 'email' => 'ana@coro.com', 'active' => true]);
        $headers = ['X-API-KEY' => 'test-key', 'Authorization' => 'Bearer ana@coro.com'];

        $this->postJson('/api/devices', ['token' => 'fcm-123'], $headers)->assertOk();
        $this->postJson('/api/devices', ['token' => 'fcm-123'], $headers)->assertOk();

        $this->assertSame(1, $member->deviceTokens()->count());
    }

    public function test_miembro_borra_su_telefono_al_cerrar_sesion(): void
    {
        $member = Member::create(['name' => 'Ana', 'email' => 'ana@coro.com', 'active' => true]);
        $member->deviceTokens()->create(['token' => 'fcm-123']);

        $this->deleteJson('/api/devices', ['token' => 'fcm-123'], ['X-API-KEY' => 'test-key', 'Authorization' => 'Bearer ana@coro.com'])
            ->assertNoContent();

        $this->assertSame(0, DeviceToken::count());
    }

    public function test_quien_no_es_miembro_no_puede_registrar_telefono(): void
    {
        $this->postJson('/api/devices', ['token' => 'fcm-123'], ['X-API-KEY' => 'test-key', 'Authorization' => 'Bearer extrano@gmail.com'])
            ->assertForbidden();

        $this->assertSame(0, DeviceToken::count());
    }
}
