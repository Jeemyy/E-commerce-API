<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\User;

class CouponService
{
    public function validateForUser(string $code, User $user, float $subtotal): Coupon
    {
        $coupon = Coupon::where('code', $code)->firstOrFail();
        if (! $coupon->isCurrentlyValid()) {
            abort(422, 'Coupon is not valid');
        }
        if ($coupon->min_subtotal && $subtotal < (float) $coupon->min_subtotal) {
            abort(422, 'Subtotal does not meet coupon minimum');
        }
        $pivot = $coupon->users()->where('user_id', $user->id)->first();
        $usedByUser = $pivot?->pivot->used_count ?? 0;
        if ($usedByUser >= $coupon->usage_limit_per_user) {
            abort(422, 'Coupon usage limit reached for this user');
        }
        return $coupon;
    }

    public function recordUsage(Coupon $coupon, User $user): void
    {
        $coupon->increment('used_count');
        $existing = $coupon->users()->where('user_id', $user->id)->first();
        if ($existing) {
            $coupon->users()->updateExistingPivot($user->id, [
                'used_count' => ($existing->pivot->used_count ?? 0) + 1,
            ]);
        } else {
            $coupon->users()->attach($user->id, ['used_count' => 1]);
        }
    }
}
