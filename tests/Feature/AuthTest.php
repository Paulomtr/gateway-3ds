<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_sem_token_nao_cria_pagamento(): void
    {
        $this->postJson('/api/payments', [])->assertUnauthorized();
    }

    public function test_sem_cabecalho_json_responde_401(): void
    {
        $this->post('/api/payments')->assertUnauthorized();
    }
}
