<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Tournament;
use App\Models\User;
use App\Models\WeightCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class TournamentEligibility
{
    public static function hasNextYearColumn(): bool
    {
        static $has = null;
        if ($has === null) {
            $has = Schema::hasColumn('tournaments', 'next_year');
        }

        return $has;
    }

    public static function requestFlag($request): int
    {
        return (int) $request->input('next_year', 0) === 1 ? 1 : 0;
    }

    public static function assignFlag($tournament, $request): void
    {
        if (self::hasNextYearColumn()) {
            $tournament->next_year = self::requestFlag($request);
        }
    }

    public static function usesNextYear($tournament): bool
    {
        return self::hasNextYearColumn() && !empty($tournament->next_year);
    }

    public static function hasProfile(?User $user, $weight = null): bool
    {
        if (!$user) {
            return false;
        }

        $weight = $weight ?? $user->weight;

        return !empty($weight) && !empty($user->gender) && !empty($user->dob);
    }

    public static function competitionAge(User $user, bool $nextYear = false): ?int
    {
        if (empty($user->dob)) {
            return null;
        }

        $age = Carbon::now()->year - Carbon::parse($user->dob)->year;

        return $nextYear ? $age + 1 : $age;
    }

    public static function categoryIds(User $user, bool $nextYear = false): array
    {
        $age = self::competitionAge($user, $nextYear);
        if ($age === null) {
            return [];
        }

        return Category::where('min', '<=', $age)
            ->where('max', '>=', $age)
            ->where('status', 1)
            ->pluck('id')
            ->all();
    }

    public static function weightCategoryIds(User $user, $weight, bool $nextYear = false, string $mode = 'apply'): array
    {
        $categoryIds = self::categoryIds($user, $nextYear);
        if (empty($weight) || empty($user->gender) || empty($categoryIds)) {
            return [];
        }

        $query = WeightCategory::where('gender', $user->gender)
            ->whereIn('category', $categoryIds)
            ->where('status', 1);

        if ($mode === 'range') {
            $query->where('min', '<=', $weight)->where('max', '>=', $weight);
        } else {
            $query->where(function ($query) use ($weight) {
                $query->where('min', '<=', $weight)
                    ->where(function ($subQuery) use ($weight) {
                        $subQuery->where('max', '>=', $weight)
                            ->orWhere('max', 0);
                    })
                    ->orWhere(function ($subQuery) use ($weight) {
                        $subQuery->where('min', 0)
                            ->where('max', '>=', $weight);
                    });
            });
        }

        return $query->pluck('id')->all();
    }

    public static function hasAnyWeightMatch(User $user, $weight, string $mode = 'apply'): bool
    {
        return !empty(self::weightCategoryIds($user, $weight, false, $mode))
            || !empty(self::weightCategoryIds($user, $weight, true, $mode));
    }

    public static function constrain($query, User $user, $weight = null, string $mode = 'apply', bool $requireWeight = true)
    {
        $weight = $weight ?? $user->weight;
        $useNextYear = self::hasNextYearColumn();

        $currentCats = self::categoryIds($user, false);
        $nextCats = $useNextYear ? self::categoryIds($user, true) : [];
        $currentWeights = $requireWeight ? self::weightCategoryIds($user, $weight, false, $mode) : [];
        $nextWeights = ($requireWeight && $useNextYear) ? self::weightCategoryIds($user, $weight, true, $mode) : [];

        if (!$useNextYear) {
            if (empty($currentCats) || ($requireWeight && empty($currentWeights))) {
                return $query->whereRaw('0 = 1');
            }

            $query->whereIn('category', $currentCats);
            if ($requireWeight) {
                $query->whereIn('weight_category', $currentWeights);
            }

            return $query;
        }

        return $query->where(function ($outer) use ($currentCats, $nextCats, $currentWeights, $nextWeights, $requireWeight) {
            $outer->where(function ($current) use ($currentCats, $currentWeights, $requireWeight) {
                $current->where(function ($flag) {
                    $flag->where('next_year', 0)->orWhereNull('next_year');
                });

                if (empty($currentCats) || ($requireWeight && empty($currentWeights))) {
                    $current->whereRaw('0 = 1');
                    return;
                }

                $current->whereIn('category', $currentCats);
                if ($requireWeight) {
                    $current->whereIn('weight_category', $currentWeights);
                }
            })->orWhere(function ($next) use ($nextCats, $nextWeights, $requireWeight) {
                $next->where('next_year', 1);

                if (empty($nextCats) || ($requireWeight && empty($nextWeights))) {
                    $next->whereRaw('0 = 1');
                    return;
                }

                $next->whereIn('category', $nextCats);
                if ($requireWeight) {
                    $next->whereIn('weight_category', $nextWeights);
                }
            });
        });
    }

    public static function matches(User $user, Tournament $tournament, $weight = null, string $mode = 'apply'): bool
    {
        $weight = $weight ?? $user->weight;
        if ((string) $tournament->gender !== (string) $user->gender) {
            return false;
        }

        $nextYear = self::usesNextYear($tournament);
        $categoryIds = array_map('strval', self::categoryIds($user, $nextYear));
        if (!in_array((string) $tournament->category, $categoryIds, true)) {
            return false;
        }

        if (empty($tournament->weight_category)) {
            return true;
        }

        $weightIds = array_map('strval', self::weightCategoryIds($user, $weight, $nextYear, $mode));

        return in_array((string) $tournament->weight_category, $weightIds, true);
    }

    public static function labelNextYear($tournaments)
    {
        return collect($tournaments)->map(function ($tournament) {
            if (!empty($tournament->next_year) && strpos((string) $tournament->title, 'Next Year') === false) {
                $tournament->title = $tournament->title . ' (Next Year)';
            }

            return $tournament;
        })->values();
    }
}
