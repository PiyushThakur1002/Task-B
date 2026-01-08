<?php
namespace UserDiscounts\Services;

use DB;
use UserDiscounts\Models\Discount;
use UserDiscounts\Models\UserDiscount;
use UserDiscounts\Events\DiscountAssigned;
use UserDiscounts\Events\DiscountRevoked;
use UserDiscounts\Events\DiscountApplied;

class DiscountManager
{
    public function assign(int $userId, int $discountId): void
    {
        UserDiscount::firstOrCreate([
            'user_id' => $userId,
            'discount_id' => $discountId
        ]);

        event(new DiscountAssigned($userId, $discountId));
    }

    public function revoke(int $userId, int $discountId): void
    {
        UserDiscount::where(compact('userId', 'discountId'))->delete();
        event(new DiscountRevoked($userId, $discountId));
    }

    public function eligibleFor(int $userId)
    {
        return Discount::where('active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->whereHas('userDiscounts', function ($q) use ($userId) {
                $q->where('user_id', $userId)
                    ->where(function ($q) {
                        $q->whereNull('usage_limit')
                            ->orWhereColumn('used', '<', 'usage_limit');
                    });
            })->get();
    }

    public function apply(int $userId, float $amount): float
    {
        return DB::transaction(function () use ($userId, $amount) {

            $original = $amount;
            $discounts = $this->eligibleFor($userId);

            foreach ($discounts as $discount) {

                if ($discount->type === 'percentage') {
                    $amount -= ($amount * $discount->value / 100);
                } else {
                    $amount -= $discount->value;
                }

                UserDiscount::where('user_id', $userId)
                    ->where('discount_id', $discount->id)
                    ->lockForUpdate()
                    ->increment('used');
            }

            $amount = max(0, round($amount, config('discounts.rounding')));

            event(new DiscountApplied($userId, $original, $amount));

            return $amount;
        });
    }
}