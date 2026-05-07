<?php

namespace App\Domain\OrderManagement\Services;

class PaymentSimulatorService
{
    public function process(float $total): bool
    {
        // Orders over $999 fail — deterministic rule from AGENT.md
        return $total <= 999;
    }
}
