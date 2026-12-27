<?php

namespace App\Services;

class FakeIssuer
{
    public function authenticate(string $cardLast4): string
    {
        return match ($cardLast4) {
            '0000' => 'declined',
            '9999' => 'challenge_required',
            default => 'authenticated',
        };
    }
}