<?php

namespace UserDiscounts\Tests\Unit;

use UserDiscounts\Tests\TestCase;
use App\Models\User;
use UserDiscounts\Models\Discount;
use UserDiscounts\Services\DiscountManager;

class DiscountApplyTest extends TestCase
{

    public function discount_is_applied_correctly()
    {
        $user = User::factory()->create();

        $discount = Discount::create([
            'name' => 'Ten Percent',
            'type' => 'percentage',
            'value' => 10,
            'active' => true,
        ]);

        app(DiscountManager::class)->assign($user->id, $discount->id);

        $final = app(DiscountManager::class)->apply($user->id, 100);

        $this->assertEquals(90, $final);
    }
}
