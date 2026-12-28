<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_sem_token_nao_cria_pagamento(): void
    {
        $this->postJson('/api/payments', [])->assertUnauthorized();
    }
}