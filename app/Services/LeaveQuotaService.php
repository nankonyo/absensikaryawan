<?php

namespace App\Services;

use App\Models\Leave;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;

class LeaveQuotaService
{
    public function annualQuota(): int
    {
        return max(1, (int) Setting::get('annual_leave_quota', 12));
    }

    /**
     * Sisa cuti tahunan dengan akumulasi sisa tahun-tahun sebelumnya.
     *
     * @return array{year: int, base: int, carry_in: int, entitlement: int, used: int, remaining: int}
     */
    public function summary(User $user, ?int $year = null, ?int $excludeLeaveId = null): array
    {
        $year ??= (int) now()->year;
        $base = $this->annualQuota();
        $startYear = min($year, $this->startYear($user));

        $carryIn = 0;

        for ($y = $startYear; $y <= $year; $y++) {
            $used = $this->usedDays((int) $user->id, $y, $excludeLeaveId);
            $entitlement = $base + $carryIn;
            $remaining = max(0, $entitlement - $used);

            if ($y === $year) {
                return [
                    'year' => $year,
                    'base' => $base,
                    'carry_in' => $carryIn,
                    'entitlement' => $entitlement,
                    'used' => $used,
                    'remaining' => $remaining,
                ];
            }

            $carryIn = $remaining;
        }

        return [
            'year' => $year,
            'base' => $base,
            'carry_in' => 0,
            'entitlement' => $base,
            'used' => 0,
            'remaining' => $base,
        ];
    }

    protected function usedDays(int $userId, int $year, ?int $excludeLeaveId = null): int
    {
        return (int) Leave::where('user_id', $userId)
            ->whereIn('status', ['pending', 'approved'])
            ->whereHas('leaveType', fn ($query) => $query->where('deducts_quota', true))
            ->whereYear('start_date', $year)
            ->when($excludeLeaveId, fn ($query) => $query->where('id', '!=', $excludeLeaveId))
            ->sum('days');
    }

    protected function startYear(User $user): int
    {
        $createdYear = $user->created_at ? (int) $user->created_at->year : (int) now()->year;
        $earliestLeave = Leave::where('user_id', $user->id)->min('start_date');

        if ($earliestLeave) {
            return min($createdYear, Carbon::parse($earliestLeave)->year);
        }

        return $createdYear;
    }
}
