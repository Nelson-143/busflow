<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ApprovalFlow
{
    public static function normalize($flow = null, array $fallback = ['company_admin']): array
    {
        if (is_string($flow)) {
            $flow = [$flow];
        }

        if (! is_array($flow)) {
            $flow = [];
        }

        return collect($flow ?: $fallback)
            ->map(fn ($step) => is_array($step) ? ($step['role'] ?? $step['key'] ?? null) : $step)
            ->map(fn ($step) => Str::slug((string) $step, '_'))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public static function currentStep(Model $model): ?string
    {
        $flow = self::normalize($model->approval_flow ?? []);
        $index = (int) ($model->approval_step ?? 0);

        return $flow[$index] ?? null;
    }

    public static function canApprove(Model $model, User $user): bool
    {
        $step = self::currentStep($model);

        if (! $step) {
            return true;
        }

        return self::userMatchesStep($user, $step);
    }

    public static function userMatchesStep(User $user, string $step): bool
    {
        $step = Str::slug($step, '_');
        $profileName = Str::slug((string) data_get($user->teamProfile?->role_settings, 'access_profile_name'), '_');
        $permissions = $user->teamProfile?->permissions ?? [];

        return $user->role === $step
            || ($step === 'owner' && $user->role === 'company_admin')
            || ($step === 'manager' && $user->role === 'company_admin')
            || ($step === 'company_admin' && $user->role === 'company_admin')
            || ($step === 'clerk' && $user->role === 'front_desk_clerk')
            || ($profileName && $profileName === $step)
            || in_array($step, $permissions, true);
    }

    public static function advance(Model $model, User $user, ?string $note = null): bool
    {
        $flow = self::normalize($model->approval_flow ?? []);
        $step = self::currentStep($model) ?: 'final';
        $history = $model->approval_history ?? [];

        $history[] = [
            'step' => $step,
            'approved_by' => $user->id,
            'approved_by_name' => $user->name,
            'approved_at' => now()->toDateTimeString(),
            'note' => $note,
        ];

        $nextStep = (int) ($model->approval_step ?? 0) + 1;
        $complete = $nextStep >= count($flow);

        $model->forceFill([
            'approval_step' => $complete ? max(0, count($flow) - 1) : $nextStep,
            'approval_history' => $history,
        ]);

        return $complete;
    }

    public static function label(?string $step): string
    {
        return $step ? Str::headline($step) : 'Final approval';
    }
}
