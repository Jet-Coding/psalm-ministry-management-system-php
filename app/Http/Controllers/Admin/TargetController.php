<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TargetController extends Controller
{
    private array $indicators = [
        'evangelistic_contacts',
        'spiritual_interest',
        'enrolled',
        'decision',
        'graduates',
    ];

    /**
     * Display the ministry targets dashboard.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'scope_type' => ['nullable', 'in:central,district,campus'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'campus_id' => ['nullable', 'integer', 'exists:campuses,id'],
        ]);

        $year = (int) ($filters['year'] ?? now()->year);
        $scopeType = $filters['scope_type'] ?? 'central';

        $districtId = $filters['district_id'] ?? null;
        $campusId = $filters['campus_id'] ?? null;

        $scopeId = $this->resolveScopeId(
            $scopeType,
            $districtId,
            $campusId
        );

        $monthlyRows = DB::table('monthly_targets')
            ->where('year', $year)
            ->where('scope_type', $scopeType)
            ->where('scope_id', $scopeId)
            ->get();

        $targets = [];

        foreach ($monthlyRows as $row) {
            foreach ($this->indicators as $indicator) {
                $targets[$row->month][$indicator] = $row->$indicator;
            }
        }

        $annualRow = DB::table('annual_targets')
            ->where('year', $year)
            ->where('scope_type', $scopeType)
            ->where('scope_id', $scopeId)
            ->first();

        $annualTargets = [];

        if ($annualRow) {
            foreach ($this->indicators as $indicator) {
                $annualTargets[$indicator] = $annualRow->$indicator;
            }
        }

        // Actual reporting will be connected after the source modules
        // have the required indicator fields and reporting relationships.
        $actuals = [];

        $districts = DB::table('districts')
            ->orderBy('district_name')
            ->get();

        $campusesQuery = DB::table('campuses')
            ->orderBy('campus_name');

        if ($districtId) {
            $campusesQuery->where('district_id', $districtId);
        }

        $campuses = $campusesQuery->get();

        return view('admin.targets.index', compact(
            'year',
            'targets',
            'actuals',
            'annualTargets',
            'districts',
            'campuses'
        ))->with([
            'reportingYear' => $year,
        ]);
    }

    /**
     * Save monthly targets.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'scope_type' => ['required', 'in:central,district,campus'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'campus_id' => ['nullable', 'integer', 'exists:campuses,id'],

            'targets' => ['required', 'array'],
            'targets.*' => ['array'],

            'targets.*.evangelistic_contacts' => ['nullable', 'integer', 'min:0'],
            'targets.*.spiritual_interest' => ['nullable', 'integer', 'min:0'],
            'targets.*.enrolled' => ['nullable', 'integer', 'min:0'],
            'targets.*.decision' => ['nullable', 'integer', 'min:0'],
            'targets.*.graduates' => ['nullable', 'integer', 'min:0'],
        ]);

        $scopeId = $this->resolveScopeId(
            $data['scope_type'],
            $data['district_id'] ?? null,
            $data['campus_id'] ?? null
        );

        DB::transaction(function () use ($data, $scopeId) {
            for ($month = 1; $month <= 12; $month++) {
                $monthData = $data['targets'][$month] ?? [];

                $values = [];

                foreach ($this->indicators as $indicator) {
                    $values[$indicator] =
                        ($monthData[$indicator] ?? '') === ''
                            ? null
                            : ($monthData[$indicator] ?? null);
                }

                DB::table('monthly_targets')->updateOrInsert(
                    [
                        'year' => $data['year'],
                        'month' => $month,
                        'scope_type' => $data['scope_type'],
                        'scope_id' => $scopeId,
                    ],
                    array_merge($values, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                );
            }
        });

        return redirect()
            ->route('admin.targets.index', [
                'year' => $data['year'],
                'scope_type' => $data['scope_type'],
                'district_id' => $data['district_id'] ?? null,
                'campus_id' => $data['campus_id'] ?? null,
            ])
            ->with('success', 'Monthly targets saved successfully.');
    }

    /**
     * Save separate annual target overrides.
     */
    public function updateAnnual(Request $request)
    {
        $data = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'scope_type' => ['required', 'in:central,district,campus'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'campus_id' => ['nullable', 'integer', 'exists:campuses,id'],

            'annual_targets' => ['required', 'array'],
            'annual_targets.evangelistic_contacts' => ['nullable', 'integer', 'min:0'],
            'annual_targets.spiritual_interest' => ['nullable', 'integer', 'min:0'],
            'annual_targets.enrolled' => ['nullable', 'integer', 'min:0'],
            'annual_targets.decision' => ['nullable', 'integer', 'min:0'],
            'annual_targets.graduates' => ['nullable', 'integer', 'min:0'],
        ]);

        $scopeId = $this->resolveScopeId(
            $data['scope_type'],
            $data['district_id'] ?? null,
            $data['campus_id'] ?? null
        );

        $values = [];

        foreach ($this->indicators as $indicator) {
            $value = $data['annual_targets'][$indicator] ?? '';

            $values[$indicator] = $value === '' ? null : $value;
        }

        DB::table('annual_targets')->updateOrInsert(
            [
                'year' => $data['year'],
                'scope_type' => $data['scope_type'],
                'scope_id' => $scopeId,
            ],
            array_merge($values, [
                'created_at' => now(),
                'updated_at' => now(),
            ])
        );

        return redirect()
            ->route('admin.targets.index', [
                'year' => $data['year'],
                'scope_type' => $data['scope_type'],
                'district_id' => $data['district_id'] ?? null,
                'campus_id' => $data['campus_id'] ?? null,
            ])
            ->with('success', 'Annual target overrides saved successfully.');
    }

    /**
     * Determine the correct scope ID.
     * Central = 0, District = district ID, Campus = campus ID.
     */
    private function resolveScopeId(
        string $scopeType,
        ?int $districtId,
        ?int $campusId
    ): int {
        if ($scopeType === 'central') {
            return 0;
        }

        if ($scopeType === 'district') {
            if (!$districtId) {
                throw ValidationException::withMessages([
                    'district_id' => 'Please select a district.',
                ]);
            }

            return $districtId;
        }

        if ($scopeType === 'campus') {
            if (!$campusId) {
                throw ValidationException::withMessages([
                    'campus_id' => 'Please select a campus.',
                ]);
            }

            $campus = DB::table('campuses')
                ->where('id', $campusId)
                ->first();

            if (!$campus) {
                throw ValidationException::withMessages([
                    'campus_id' => 'The selected campus does not exist.',
                ]);
            }

            if ($districtId && (int) $campus->district_id !== $districtId) {
                throw ValidationException::withMessages([
                    'campus_id' => 'The selected campus does not belong to the selected district.',
                ]);
            }

            return (int) $campus->id;
        }

        throw ValidationException::withMessages([
            'scope_type' => 'Invalid target scope.',
        ]);
    }
}
