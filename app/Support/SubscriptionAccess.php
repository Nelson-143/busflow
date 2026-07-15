<?php

namespace app\Support;

class SubscriptionAccess
{
    public static function planKey(?string $planName): ?string
    {
        if (!$planName) {
            return null;
        }

        return str($planName)
            ->lower()
            ->replace([' ', '-', '_'], '')
            ->toString();
    }

    public static function allows(?string $planKey, string $feature): bool
    {
        if (!$planKey) {
            return false;
        }

        $features = config("subscriptions.tiers.{$planKey}.features", []);

        return in_array('*', $features, true) || in_array($feature, $features, true);
    }

    public static function tiers(): array
    {
        return config('subscriptions.tiers', []);
    }
}
