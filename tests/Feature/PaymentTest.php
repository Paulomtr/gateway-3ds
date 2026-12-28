<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

use App\Models\User;
use Laravel\Sanctum\Sanctum;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private array $payload = ['amount' => 1500, 'card_last4' => '1111'];

    private array $headers = ['Idempotency-Key' => 'pedido-001'];
    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }
    public function test_cria_pagamento(): void
    {
        $this->postJson('/api/payments', $this->payload, $this->headers)
            ->assertCreated()
            ->assertJsonPath('status', 'authenticated');
    }
    public function test_emissor_recusa_cartao(): void
    {
        $this->postJson('/api/payments', ['amount' => 1500, 'card_last4' => '0000'], $this->headers)
            ->assertCreated()
            ->assertJsonPath('status', 'declined');
    }

    public function test_repeticao_nao_duplica(): void
    {
        $first = $this->postJson('/api/payments', $this->payload, $this->headers);

        $this->postJson('/api/payments', $this->payload, $this->headers)
            ->assertOk()
            ->assertJsonPath('id', $first->json('id'));

        $this->assertDatabaseCount('payments', 1);
    }

    public function test_mesma_chave_com_outro_valor_gera_conflito(): void
    {
        $this->postJson('/api/payments', $this->payload, $this->headers);

        $this->postJson('/api/payments', ['amount' => 9999, 'card_last4' => '1111'], $this->headers)
            ->assertConflict();
    }
    public function test_desafio_com_codigo_correto(): void
    {
        $id = $this->postJson('/api/payments', ['amount' => 1500, 'card_last4' => '9999'], $this->headers)
            ->assertJsonPath('status', 'challenge_required')
            ->json('id');

        $this->postJson("/api/payments/{$id}/challenge", ['code' => '123456'])
            ->assertOk()
            ->assertJsonPath('status', 'authenticated');

        $this->postJson("/api/payments/{$id}/challenge", ['code' => '123456'])
            ->assertConflict();
    }

    public function test_outro_usuario_nao_ve_o_pagamento(): void
    {
        $id = $this->postJson('/api/payments', $this->payload, $this->headers)->json('id');

        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/payments/{$id}")->assertNotFound();
        $this->postJson("/api/payments/{$id}/challenge", ['code' => '123456'])->assertNotFound();
    }
}