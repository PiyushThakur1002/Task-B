<?php
namespace UserDiscounts\Events;

class DiscountAssigned
{
    public function __construct(
        public int $userId,
        public int $discountId
    ) {
    }
}
