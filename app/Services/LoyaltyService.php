<?php

namespace App\Services;

use App\Models\LoyaltyCard;
use App\Models\User;

class LoyaltyService
{
    protected const BEANS_PER_FREE_DRINK = 5;

    /**
     * Add one bean to the user's loyalty card and overall bean_points.
     */
    public function addBean(User $user): void
    {
        $user->increment('bean_points');

        $loyaltyCard = $this->getOrCreateCard($user);
        $loyaltyCard->increment('total_beans');
    }

    /**
     * Determine whether the user has earned at least one free drink that
     * has not yet been claimed.
     */
    public function checkReward(User $user): bool
    {
        $card = $this->getOrCreateCard($user);

        $earned  = intdiv($card->total_beans, self::BEANS_PER_FREE_DRINK);
        $claimed = $card->free_drinks_claimed;

        return $earned > $claimed;
    }

    /**
     * Redeem one free drink reward for the given user.
     * Returns true if successful, false if no reward is available.
     */
    public function redeemReward(User $user): bool
    {
        if (! $this->checkReward($user)) {
            return false;
        }

        $card = $this->getOrCreateCard($user);
        $card->increment('free_drinks_claimed');

        return true;
    }

    /**
     * Get or create a LoyaltyCard for the user.
     */
    public function getOrCreateCard(User $user): LoyaltyCard
    {
        return LoyaltyCard::firstOrCreate(
            ['user_id' => $user->id],
            ['total_beans' => 0, 'free_drinks_claimed' => 0]
        );
    }
}
