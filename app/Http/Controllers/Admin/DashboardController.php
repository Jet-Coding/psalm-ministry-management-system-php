<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CclSession;
use App\Models\Discipleship;
use App\Models\Evangelism;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'month' => ['nullable', 'integer', 'between:1,12'],
        ]);

        $year = $filters['year'] ?? null;
        $month = $filters['month'] ?? null;

        $evangelismQuery = Evangelism::query();
        $sessionQuery = CclSession::query();

        if ($year) {
            $evangelismQuery->whereYear('date_reached', $year);
            $sessionQuery->whereYear('session_date', $year);
        }
        if ($month) {
            $evangelismQuery->whereMonth('date_reached', $month);
            $sessionQuery->whereMonth('session_date', $month);
        }

        $stats = [
            'total_evangelistic_contacts' => (clone $evangelismQuery)->count(),
            'monthly_evangelistic_contacts' => Evangelism::whereMonth('date_reached', $month ?: now()->month)->whereYear('date_reached', $year ?: now()->year)->count(),
            'yearly_evangelistic_contacts' => Evangelism::whereYear('date_reached', $year ?: now()->year)->count(),
            'total_ccl_sessions' => (clone $sessionQuery)->where('session_conducted', true)->count(),
            'total_enrolled' => Discipleship::count(),
        ];

        // Data-backed dashboard overview using the existing database structure.
        $disciplesQuery = Discipleship::query();
        if ($year) $disciplesQuery->whereYear('created_at', $year);
        if ($month) $disciplesQuery->whereMonth('created_at', $month);

        $stats['enrolled_in_period'] = (clone $disciplesQuery)->count();
        $stats['active_districts'] = DB::table('districts')->where('status', 'active')->count();
        $stats['active_campuses'] = DB::table('campuses')->where('status', 'active')->count();

        // Targets are centrally configured in the current schema. District/campus
        // actuals cannot be reliably attributed until source records carry IDs.
        $targetYear = (int) ($year ?: now()->year);
        $annualTarget = DB::table('annual_targets')
            ->where('year', $targetYear)->where('scope_type', 'central')->where('scope_id', 0)->first();
        $monthlyTargetQuery = DB::table('monthly_targets')
            ->where('year', $targetYear)->where('scope_type', 'central')->where('scope_id', 0);
        if ($month) $monthlyTargetQuery->where('month', $month);
        $monthlyTargetRows = $monthlyTargetQuery->get();
        // An annual override is optional per indicator. If one indicator is
        // blank, fall back to the sum of that indicator's monthly allocations.
        $targetValue = function (string $indicator) use ($month, $annualTarget, $monthlyTargetRows): int {
            if ($month) {
                return (int) $monthlyTargetRows->sum($indicator);
            }

            $annualValue = $annualTarget?->{$indicator};
            return $annualValue !== null
                ? (int) $annualValue
                : (int) $monthlyTargetRows->sum($indicator);
        };

        $stats['target_evangelistic_contacts'] = $targetValue('evangelistic_contacts');
        $stats['target_enrolled'] = $targetValue('enrolled');
        $stats['target_spiritual_interest'] = $targetValue('spiritual_interest');
        $stats['target_decisions'] = $targetValue('decision');
        $stats['target_graduates'] = $targetValue('graduates');

        // Compare actuals only for indicators supported by existing source fields.
        $actualEvangelismQuery = Evangelism::query()->whereYear('date_reached', $targetYear);
        $actualEnrollmentQuery = Discipleship::query()->whereYear('created_at', $targetYear);
        if ($month) {
            $actualEvangelismQuery->whereMonth('date_reached', $month);
            $actualEnrollmentQuery->whereMonth('created_at', $month);
        }

        $stats['actual_evangelistic_contacts'] = (clone $actualEvangelismQuery)->count();
        // created_at is only the database record creation timestamp; it is not
        // a verified enrollment date. Keep it as a separate activity count and
        // do not compare it with the official enrollment target.
        $stats['discipleship_records_added'] = (clone $actualEnrollmentQuery)->count();
        $stats['evangelism_target_progress'] = $stats['target_evangelistic_contacts'] > 0
            ? min(100, round(($stats['actual_evangelistic_contacts'] / $stats['target_evangelistic_contacts']) * 100, 1))
            : null;

        // These metrics are not represented by fields or relationships in the current schema.
        $unsupportedMetrics = [
            'total_spiritual_interest', 'monthly_spiritual_interest', 'yearly_spiritual_interest',
            'total_decisions', 'total_graduates', 'active_disciples', 'active_ccl_leaders',
            'disciples_needing_followup', 'leaders_active_this_week', 'leaders_without_activity',
            'leaders_needing_followup', 'disciples_currently_taking_ccl',
            'disciples_without_recent_activity', 'disciples_with_no_recent_progress',
        ];
        foreach ($unsupportedMetrics as $metric) {
            $stats[$metric] = 0;
        }

        $recentEvangelism = (clone $evangelismQuery)->latest('date_reached')->take(8)->get();

        $years = Evangelism::query()
            ->selectRaw('YEAR(date_reached) as report_year')
            ->distinct()
            ->orderByDesc('report_year')
            ->pluck('report_year');
        if (!$years->contains(now()->year)) {
            $years->prepend(now()->year);
        }

        $districts = DB::table('districts')->orderBy('district_name')->get(['id', 'district_name as name']);
        $campuses = DB::table('campuses')->orderBy('campus_name')->get(['id', 'campus_name as name']);

        // Show district/campus target allocations from the existing target scopes.
        // These are allocations only; actual ministry records do not yet carry
        // district_id/campus_id foreign keys, so no scoped actuals are inferred.
        $districtAnnualTargets = DB::table('annual_targets')
            ->where('year', $targetYear)->where('scope_type', 'district')
            ->get()->keyBy('scope_id');
        $districtMonthlyTargetsQuery = DB::table('monthly_targets')
            ->where('year', $targetYear)->where('scope_type', 'district');
        if ($month) $districtMonthlyTargetsQuery->where('month', $month);
        $districtMonthlyTargets = $districtMonthlyTargetsQuery->get()->groupBy('scope_id');

        $campusAnnualTargets = DB::table('annual_targets')
            ->where('year', $targetYear)->where('scope_type', 'campus')
            ->get()->keyBy('scope_id');
        $campusMonthlyTargetsQuery = DB::table('monthly_targets')
            ->where('year', $targetYear)->where('scope_type', 'campus');
        if ($month) $campusMonthlyTargetsQuery->where('month', $month);
        $campusMonthlyTargets = $campusMonthlyTargetsQuery->get()->groupBy('scope_id');

        $targetIndicators = [
            'evangelistic_contacts', 'spiritual_interest', 'enrolled', 'decision', 'graduates',
        ];
        $buildScopeTargets = function ($records, $annualTargets, $monthlyTargets) use ($targetIndicators, $month) {
            return $records->map(function ($record) use ($annualTargets, $monthlyTargets, $targetIndicators, $month) {
                $annual = $annualTargets->get($record->id);
                $monthly = $monthlyTargets->get($record->id, collect());
                $targets = [];
                foreach ($targetIndicators as $indicator) {
                    $monthlyTotal = (int) $monthly->sum($indicator);
                    $annualValue = $annual ? $annual->{$indicator} : null;
                    $targets[$indicator] = $month
                        ? $monthlyTotal
                        : ($annualValue !== null ? (int) $annualValue : $monthlyTotal);
                }
                return (object) array_merge((array) $record, ['targets' => $targets]);
            });
        };

        $districtTargetSummary = $buildScopeTargets(
            DB::table('districts')->orderBy('district_name')->get(['id', 'district_name as name']),
            $districtAnnualTargets,
            $districtMonthlyTargets
        );
        $campusTargetSummary = $buildScopeTargets(
            DB::table('campuses')->orderBy('campus_name')->get(['id', 'campus_name as name', 'district_id']),
            $campusAnnualTargets,
            $campusMonthlyTargets
        );

        // Current schema does not associate CCL sessions with a leader entity.
        $weeklyLeaderActivity = collect();
        $disciplers = collect();

        return view('admin.dashboard', compact(
            'stats', 'recentEvangelism', 'weeklyLeaderActivity', 'districts',
            'campuses', 'disciplers', 'years', 'districtTargetSummary', 'campusTargetSummary'
        ));
    }
}
