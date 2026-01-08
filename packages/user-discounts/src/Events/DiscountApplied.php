<?php

namespace UserDiscounts\Events;

class DiscountApplied
{
    public int $userId;
    public float $amountBefore;
    public float $amountAfter;

    public function __construct(int $userId, float $amountBefore, float $amountAfter)
    {
        $this->userId = $userId;
        $this->amountBefore = $amountBefore;
        $this->amountAfter = $amountAfter;
    }
}
